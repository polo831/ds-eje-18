<?php
namespace App\Models;
class VideoJuegoModel {
    
    public $Id;
    public $Nombre;
    public $Desarrollador;
    public $AnioLanzamiento;
    public $Plataforma;
    public $Precio;
    public $Clasificacion;

    public function obtenerTodos() {

        $vj1 = new VideoJuegoModel();
        $vj1 -> Id = '1';
        $vj1 -> Nombre = 'The Legend of Zelda: Breath of the Wild';
        $vj1 -> Desarrollador = 'Nintendo';
        $vj1 -> AnioLanzamiento = '1991';
        $vj1 -> Plataforma = 'Nintendo Switch, Wii U';
        $vj1 -> Precio = '$55';
        $vj1 -> Clasificacion = 'Everyone 10+ (E10+)';

        $vj2 = new VideoJuegoModel();
        $vj2 -> Id = '2';
        $vj2 -> Nombre = 'God of War (2018)';
        $vj2 -> Desarrollador = 'Santa Monica Studio';
        $vj2 -> AnioLanzamiento = '1980';
        $vj2 -> Plataforma = 'PlayStation 4, PlayStation 5, PC';
        $vj2 -> Precio = '$20';
        $vj2 -> Clasificacion = 'Mature 17+ (M)';

        $vj3 = new VideoJuegoModel();
        $vj3 -> Id = '3';
        $vj3 -> Nombre = 'Minecraft';
        $vj3 -> Desarrollador = 'Mojang Studios';
        $vj3 -> AnioLanzamiento = '2011';
        $vj3 -> Plataforma = 'PC, Xbox, PlayStation, Nintendo Switch, móviles';
        $vj3 -> Precio = '$30';
        $vj3 -> Clasificacion = 'Everyone 10+ (E10+)';
        
        $vj4 = new VideoJuegoModel();
        $vj4 -> Id = '4';
        $vj4 -> Nombre = 'Medal of Honor';
        $vj4 -> Desarrollador = 'DreamWorks';
        $vj4 -> AnioLanzamiento = '1999';
        $vj4 -> Plataforma = 'PlayStation';
        $vj4 -> Precio = '$30';
        $vj4 -> Clasificacion = 'Teen';



        $videosjuegos = [$vj1, $vj2, $vj3, $vj4];


        return $videosjuegos;
    }

    
}