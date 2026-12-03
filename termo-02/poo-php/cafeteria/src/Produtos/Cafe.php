<?php
namespace App\Produtos;

class Cafe extends Bebida {
    protected function preparoEspecifico(): string {
        return "passando o café no filtro.";
    }
}