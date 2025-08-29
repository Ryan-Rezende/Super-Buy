<?php

class Produto {
    public $id;
    public $nome;
    public $preco;

    public $figura;

    // Construtor para inicializar as propriedades
    public function __construct($id, $nome, $preco, $figura) {
        $this->id = $id;
        $this->nome = $nome;
        $this->preco = $preco;
        $this->figura = $figura;
    }

    
}