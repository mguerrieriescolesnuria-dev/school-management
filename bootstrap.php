<?php

    // Bootstrap historico para inicializar constantes y Doctrine en escenarios legacy.
    // Nota: los tests usan bootstrap de PHPUnit (`vendor/autoload.php`) y la UI entra por `index.php`.
    require 'config/constants.php';
    $entityManager=require 'config/doctrine.php';
    $em=$entityManager;
