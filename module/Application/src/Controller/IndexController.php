<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Laminas\Session\Container; 
use PDO;

class IndexController extends AbstractActionController
{
    private function getDbConnection() {
        return new PDO('mysql:host=localhost;dbname=dubss_gestion;charset=utf8', 'root', 'vedia1999');
    }

    private function verificarSesion() {
        $session = new Container('user_session');
        if (!isset($session->username)) {
            return $this->redirect()->toUrl('/application/login');
        }
        return $session;
    }

    public function indexAction()
    {
        $session = $this->verificarSesion();
        if ($session instanceof \Laminas\Http\Response) return $session;

        $pdo = $this->getDbConnection();
        
        // Traer encuentros
        $sqlEncuentros = "SELECT e.id, loc.nombre AS local, vis.nombre AS visitante, e.lugar AS cancha 
                          FROM encuentros e
                          JOIN equipos loc ON e.equipo_local_id = loc.id
                          JOIN equipos vis ON e.equipo_visitante_id = vis.id
                          ORDER BY e.id ASC";
        $encuentros = $pdo->query($sqlEncuentros)->fetchAll(PDO::FETCH_ASSOC);

        // Traer todos los equipos para el CRUD administrativo
        $sqlEquipos = "SELECT * FROM equipos ORDER BY id DESC";
        $equipos = $pdo->query($sqlEquipos)->fetchAll(PDO::FETCH_ASSOC);

        return new ViewModel([
            'encuentros' => $encuentros,
            'equipos' => $equipos,
            'rol' => $session->rol,
            'username' => $session->username
        ]);
    }

    // ➕ AGREGAR EQUIPO
    public function addEquipoAction()
    {
        $this->verificarSesion();
        $request = $this->getRequest();
        if ($request->isPost()) {
            $nombre = $request->getPost()->get('nombre');
            $pdo = $this->getDbConnection();
            $stmt = $pdo->prepare("INSERT INTO equipos (nombre, categoria) VALUES (:nombre, 'Varones')");
            $stmt->execute(['nombre' => $nombre]);
        }
        return $this->redirect()->toRoute('home');
    }

    // ✏️ ACTUALIZAR EQUIPO
    public function editEquipoAction()
    {
        $this->verificarSesion();
        $request = $this->getRequest();
        if ($request->isPost()) {
            $id = $request->getPost()->get('id');
            $nombre = $request->getPost()->get('nombre');
            $pdo = $this->getDbConnection();
            $stmt = $pdo->prepare("UPDATE equipos SET nombre = :nombre WHERE id = :id");
            $stmt->execute(['nombre' => $nombre, 'id' => $id]);
        }
        return $this->redirect()->toRoute('home');
    }

    // ❌ ELIMINAR EQUIPO
    public function deleteEquipoAction()
    {
        $this->verificarSesion();
        $id = $this->params()->fromRoute('id');
        if ($id) {
            $pdo = $this->getDbConnection();
            // Primero eliminamos encuentros asociados para evitar fallos de llave foránea
            $pdo->prepare("DELETE FROM encuentros WHERE equipo_local_id = :id OR equipo_visitante_id = :id")->execute(['id' => $id]);
            $pdo->prepare("DELETE FROM equipos WHERE id = :id")->execute(['id' => $id]);
        }
        return $this->redirect()->toRoute('home');
    }

    // 🤖 EJECUTAR MOTOR DE IA DESDE LA WEB
    public function ejecutarIaAction()
    {
        $this->verificarSesion();
        
        // Ejecutamos el script de Python de forma nativa en Fedora Linux
        $output = [];
        $resultCode = null;
        exec('python3 ' . dirname(__DIR__, 4) . '/simulador_ia.py 2>&1', $output, $resultCode);
        
        return $this->redirect()->toRoute('home');
    }

    public function loginAction()
    {
        $request = $this->getRequest();
        $mensaje = '';

        if ($request->isPost()) {
            $post = $request->getPost();
            $username = $post->get('username');
            $password = $post->get('password');

            $pdo = $this->getDbConnection();
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = :user AND password = :pass");
            $stmt->execute(['user' => $username, 'pass' => $password]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $session = new Container('user_session');
                $session->username = $user['username'];
                $session->rol = $user['rol'];
                return $this->redirect()->toRoute('home');
            } else {
                $mensaje = 'Acceso denegado. Credenciales incorrectas.';
            }
        }
        return new ViewModel(['mensaje' => $mensaje]);
    }
    
    public function logoutAction()
    {
        $session = new Container('user_session');
        $session->getManager()->getStorage()->clear();
        return $this->redirect()->toUrl('/application/login');
    }
}
