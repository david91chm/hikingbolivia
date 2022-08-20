<?php
namespace common\widgets;
class Calendar{
	public $date;
	public $dia;
	public $mes;
	public $anio;
	public $dayWeek;
	public $bgDWM;
	public $countDayMonth;
	public $nom_dias;
	public $textMonths;
	//public $prev_mes;
	//public $next_mes;
	//function Calendar(){
	function __construct($d = null){
		$this->date = new \DateTime('now');
		if($d)
			$this->date = new \DateTime($d);
		//print $this->date->format('Y-m-d')."====";
		$this->dia = $this->getDay();
		$this->mes = $this->getMonth();
		$this->anio = $this->getYear();
		$this->dayWeek=$this->getDayWeek();
		$this->bgDWM=$this->getBgDayWeekMonth();
		$this->countDayMonth=$this->getCountDayMonth();
		$this->textDays = ["Lunes", "Martes", "Mi&eacute;rcoles", "Jueves", "Viernes", "S&aacute;bado", "Domingo"];
		$this->textMonths = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
		return $this;
	}
	
	/*methods setters*/
	public function setDate($fecha){
		$this->date = new \DateTime($fecha);
		/*$this->dia = $this->getDay();
		$this->mes = $this->getMonth();
		$this->anio = $this->getYear();
		$this->dayWeek=$this->getDayWeek();
		$this->bgDWM=$this->getBgDayWeekMonth();
		$this->countDayMonth=$this->getCountDayMonth();*/
	}
	public function setDia($d){
		$d=$d>0&&$d<31?$d:1;
		$this->dia=$d;
	}
	public function setMes($m){
		$this->mes=$m;
	}
	public function setYear($a){
		$this->anio=$a;
	}
	public function setNf($d){
		if($d<10)
			$d="0".$d;
		return $d;
	}
	
	/*methods getters*/
	public function getFecha(){
		return $this->anio."-".$this->mes."-".$this->dia;
	}
	public function getDay(){
		return $this->date->format('j');
		//return date('j', strtotime($this->date));
	}
	public function getMonth($t='n'){
		if($t=='n')
			return $this->date->format('n');
		else if($t=='t'){
			$n = date('n', strtotime($this->date));
			$months = $this->textMonths;
			return substr($months[$n-1], 0, 3);
		}
		else if($t=='ft'){
			$n = date('n', strtotime($this->date));
			$months = $this->textMonths;
			return $months[$n];
		}
	}
	public function getTextMonth(int $m = null) {
		//print "++++".$m."--------------------------------";
		if($m)
			return $this->textMonths[$m-1];
		//print $this->date->format('n')."->"; exit();
		$m = $this->date->format('n')-1;
		return $this->textMonths[$m];
	}
	public function getYear(){
		return $this->date->format('Y');
	}
	public function getDayWeek(){
		return $this->date->format('N');
	}
	public function getCountDayMonth(){
		return date("j",mktime(0,0,0,$this->mes+1,0,$this->anio));
	}
	public function getBgDayWeekMonth(){
		$d=$this->setNf(1);
		$m=$this->setNf($this->mes);
		return date('N', strtotime($this->anio."-".$m."-".$d));
	}
	public function getFirstDayMonth(){
		return $this->anio."-".$this->mes."-01 00:00:00";
	}
	public function getLastDayMonth(){
		//return $this->countDayMonth;
		return $this->anio."-".$this->mes."-".$this->countDayMonth." 23:59:59";
	}
	public function getFechaFull(){
		return $this->date." 00:00:00";
	}
	public function getDateExist($d, $val){
		$fi=$d." 00:00:00";
		$ff=$d." 23:59:59";
		$sw=false;
		$a="";
		foreach($val as $v){
			if($v>=$fi && $v<=$ff)
				$sw="<div style='width:8px;height:8px;background:red;border-radius:100%;float:left;clear:both;'></div>";
			/*else
				$sw = $v;*/
		}
		return $sw;
	}
	
	
	public function datePrev($mt="month"){
		return date('Y-m-d',strtotime('-1 '.$mt, strtotime($this->date)));
	}
	public function dateNext($mt="month"){
		return date('Y-m-d',strtotime('+1 '.$mt, strtotime($this->date)));
	}
}