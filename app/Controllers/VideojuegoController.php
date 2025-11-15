<?php
namespace App\Controllers;
use App\Models\VideoJuegoModel;
class VideoJuegoController {
    private $model;
    public function __construct() {
        $this->model = new VideoJuegoModel();
    }

    public function index() {
        $videosjuegos = $this->model->obtenerTodos();
        require '../app/Views/VideoJuego/index.php';
    }

   
}