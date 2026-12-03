<?php
namespace App\Produtos;

class Cha extends Bebida {
    protected function preparoEspecifico(): string {
        return "adicionando o sachê de chá na xícara.";
    }
}