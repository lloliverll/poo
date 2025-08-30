<?php 
// Definindo a classe Carro 
class torcedor{ 
    public $nome; 
    public $time; 
    public $idade; 
 
    // Construtor para inicializar o objeto 
    public function __construct($nome, $time, $idade) { 
        $this->nome = $nome; 
        $this->time = $time; 
        $this->idade = $idade; 
    } 
 
    // Método para exibir informações 
    public function exibir() { 
        echo "torcedor: {$this->nome} {$this->time} ({$this->idade})<br>"; 
    } 
} 
 
// Criando objetos (instâncias) 
$torcedor1 = new torcedor("pedro", "corinthians", 20); 
$torcedor2 = new torcedor("maria", "cruzeiro", 23); 
$torcedor3 = new torcedor("joao", "santos", 25);
$torcedor4 = new torcedor("ana", "palmeiras", 22);
$torcedor5 = new torcedor("carlos", "flamengo", 30);

// Usando métodos 
$torcedor1->exibir(); 
$torcedor2->exibir(); 
$torcedor3->exibir(); 
$torcedor4->exibir();
$torcedor5->exibir();
?>