<h1>Videos Juegos</h1>

<ul>
<?php foreach ($videosjuegos as $vj): ?>
    <li>
    <?= $vj->Id;?> -
    <?= $vj->Nombre;?> - 
    <?= $vj->Desarrollador;?> - 
    <?= $vj->AnioLanzamiento;?> - 
    <?= $vj->Plataforma;?> -
    <?= $vj->Precio;?> - 
    <?= $vj->Clasificacion;?>
    
    </li>
<?php endforeach; ?>
</ul>