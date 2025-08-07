<?php
class Base_View_Helper_TestMark extends Zend_View_Helper_Abstract{

	public function testMark(){
		if(! $this->view->isTest())
			return;
		$html =  '<div id="testmark">Тест</div>';
		$html .= '<style>
		#testmark{
		  text-align: center;
		  line-height: 20px;
		  letter-spacing: 1px;
		  background: #e65;
		  color: #f0f0f0;
		  box-shadow: 0 0 3px rgba(0,0,0,.3);
		  position: fixed; 
		  top: 10px;
		  left: -75px;
		  width: 200px;
		  transform: rotate(-45deg);
		  -webkit-transform: rotate(-45deg);
		}
		</style>';
		return $html;
	}



}



