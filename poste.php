<?php
	class Ceu{
		private $turno;
		
		public function __construct($turno){
			$this->turno = $turno;
		}
		
		public function getNome(){
			return $this->turno;
		}
	}
	class Poste{
		private $ceu;
		
		
		public function __construct(Ceu $ceu){
			$this->ceu = $ceu;
		}
		
		public function getEstado(){
			 
			
			if($this->ceu->getNome()=='dia'){
				
				return "Apaga";
			}
			if($this->ceu->getNome()=='noite'){
				return "Acesa";
			}
			
		}
	}
	
	$ceu = new ceu('noite');
	
	$poste = new Poste($ceu);
	
	//var_dump ($poste);
	
	echo $poste->getEstado();
?>