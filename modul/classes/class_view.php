<?php
class view {
	
	//osztály változói
	public $css;
	public $js;
	public $ujs;
	public $ucss;
	
	//konstruktor
	public function __construct() { 
		$this->css = array();
		$this->js = array();
		$this->ujs = array();
		$this->ucss = array();
	}
	
	//egyedi designú select input generálás
	public function lenyiloMenu($name, $menu, $style, $elso = null) {
		$return = '<select name="'.$name.'" class="'.$style.'">';
		$options = "";
		$elsoo = "";
		if ($elso == null) {
			for ($i = 0; $i < count($menu); $i++) {
				$options .= '<option value="'.$menu[$i]['value'].'">'.$menu[$i]['name'].'</option>';
			}
			$return .= $options.'</select>';
		} else {
			for ($i = 0; $i < count($menu); $i++) {
				if ($menu[$i]['value'] == $elso) {
					$elsoo = '<option value="'.$menu[$i]['value'].'">'.$menu[$i]['name'].'</option>';
				} else {
					$options .= '<option value="'.$menu[$i]['value'].'">'.$menu[$i]['name'].'</option>';
				}
				
			}
			$return .= $elsoo.$options.'</select>';
		}
		
		
		return $return;
	}

	//google barát végződés generálása
	public function googleLink($cim) {
		global $sitebase;
		$return = $sitebase->ekezettelen($cim);
		$return = str_replace(" ", "-", $return);
		$return = str_replace("/", "-", $return).".html";
		return $return;
	}
	
	//css hozzáadása a listához
	public function addCss($css) {
		$this->css[count($this->css)] = $css;
	}
	
	//egyedi CSS hozzáadása
	public function addUniqueCss($css) {
		$this->ucss[count($this->ucss)] = $css;
	}
	
	//js hozzáadása a listához
	public function addJs($js) {
		$this->js[count($this->js)] = $js;
	}
	
	//egyedi JS hozzáadása
	public function addUniqueJs($js) {
		$this->ujs[count($this->ujs)] = $js;
	}
	
	//css kód legenerálása
	public function getCss() {
		global $vroot;
		
		$return = "";
		for ($i = 0; $i < count($this->css); $i++) {
			$return .= "<link rel='stylesheet' type='text/css' href='/$vroot/css/".$this->css[$i].".css?".time()."'>\n";
		}
		echo $return;
	}
	
	//egyedi js kód generálás
	public function getUniqueCss() {
		$return = "";
		for ($i = 0; $i < count($this->ucss); $i++) {
			$return .= "<link rel='stylesheet' type='text/css' href='".$this->ucss[$i]."'>\n";
		}
		echo $return;
	}
	
	//js kód legenerálása
	public function getJs() {
		global $vroot;
		
		$return = "";
		for ($i = 0; $i < count($this->js); $i++) {
			$return .= "<script src='/$vroot/js/".$this->js[$i].".js?".time()."' type='text/javascript'></script>\n";
		}
		echo $return;
	}
	
	//egyedi js kód generálás
	public function getUniqueJs() {
		$return = "";
		for ($i = 0; $i < count($this->ujs); $i++) {
			$return .= "<script src='".$this->ujs[$i]."' type='text/javascript'></script>\n";
		}
		echo $return;
	}
	
}
?>