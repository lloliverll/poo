<?php

class medicamento {
    public $nome;
    public $laboratorio;
    public $preco;
    public $validade;
    public function __construct($nome, $laboratorio, $preco, $validade) {
        $this->nome = $nome;
        $this->laboratorio = $laboratorio;
        $this->preco = $preco;
        $this->validade = $validade;
    }
    public function exibir() {
        echo "medicamento: {$this->nome} - Laboratório: {$this->laboratorio} - Preço: R$ {$this->preco} - Validade: {$this->validade}<br>";
    }
}

$meducamento1 = new medicamento("Paracetamol", "Lab A", 10.50, "2025-12-31");
$meducamento2 = new medicamento("Ibuprofeno", "Lab B", 15.75, "2024-11-30");
$meducamento3 = new medicamento("Amoxicilina", "Lab C",25.00, "2026-01-15");
$meducamento4 = new medicamento("Dipirona", "Lab D", 8.90, "2023-10-20");
$meducamento5 = new medicamento("Cetirizina", "Lab E", 12.30, "2025-05-05");    


$meducamento1->exibir();
$meducamento2->exibir();   
$meducamento3->exibir();
$meducamento4->exibir();
$meducamento5->exibir();











?>