<?php 
	class mysql {
		public $host;
		public $user;
		public $pass;
		public $db;
		public $conn;
		
		public function __construct($host, $user, $pass,$db) {
			$this->host = $host;
			$this->user = $user;
			$this->pass= $pass;
			$this->db = $db;
			
			$this->conn();
		}
		
		public function conn() {
		
			//MYSQL SERVER
			$this->conn = mysql_connect($this->host, $this->user, $this->pass);
			mysql_set_charset('utf8',$this->conn);
			if ( ! $this->conn )
			{
				die( "Nem lehet csatlakozni a MySQL kiszolgalohoz!" ); 
			};
			mysql_select_db( $this->db) or die  ("Nem lehet megnyitni a köv. adatbázist: $this->db" .mysql_error()  );
		}
		
		public function close() {
			mysql_close($this->conn);
		}
		
	}
?>