<?php
// дефоултная бутстраповская форма
class Form_Renderer{
	public $cssRowField = 'form-group';
	public $cssRowSubmit = 'form-group text-right';
	public $cssRowError = 'has-error';
	public $cssLabel = 'control-label';
	public $cssInput = 'form-control';
	public $cssError = 'help-block';
	public $cssSubmit = 'btn btn-primary';
	
	public function __construct(array $opts = []){
		//parent::__construct();
	}

	public function decorateRow($field, $html){
		return $html;
	}

    /**
     * @param Form $form
     * @return string
     */
	public function render($form){
		$html = $form->renderForm();
		if(! empty($form->error())){
			$class = $this->cssRowField.' '.$this->cssRowError;
			$html .= '<div class="'.$class.'">';
			$html .= '<div class="'.$this->cssError.'">'.$form->error().'</div>';
			$html .= '</div>';
		}

		foreach($form->fields as $name => $f){
			$html .= "\n";
			if($f->type == 'hidden'){
				$html .= $f->render();
				continue;
			}
			if($f->type == 'submit'){
				$html .= '<div class="'.$this->cssRowSubmit.'">';
				$html .= $f->render(['class' => $this->cssSubmit]);
				$html .= '</div>';
				continue;
			}
		
			if($f->type == 'checkbox'){
				$elem = '<div class="checkbox">';
				$elem .= '<label>';
				$elem .= $f->render();
				if($f->label) $elem .= ' ' . ($f->isSafe ? $f->label : htmlentities($f->label));
				$elem .= '</label>';
				$elem .= '</div>';
			}else{
				$elem = '';
				if($f->label){
					$atr = ['for' =>  $f->name,'class'=>$this->cssLabel];
					$elem .= '<label'.$this->attrs($atr).'>';
					$elem .= htmlentities($f->label);
					$elem .= '</label>';
				}
				$elem .= $f->render(['class'=>$this->cssInput]);
			}
			$class = $this->cssRowField; 
			if(! empty($f->error))
				$class .= ' '.$this->cssRowError;
			$html .= '<div class="'.$class.'">';
			$html .= $this->decorateRow($f, $elem);
			if($f->error())
				$html .= '<div class="'.$this->cssError.'">'.$f->error().'</div>';
			$html .= '</div>';
			$html .= "\n";
		}
		$html .= '</form>';
		return $html;
	}
	private function tag($tag, array $attrs = [], $content  = null){
		$html = '<'.$tag.$this->attrs($attrs).'>';
		if($content == null) return $html;
		return $html.$content.'</'.$tag.'>';
	}
	private function attrs(array $attrs){
		$html = '';
		foreach($attrs as $key => $val)
			$html .=  $this->attr($key, $val);
		return $html;
	}
	private function attr($name, $val){
		if($val === null)
			return '';
		return ' '.htmlentities($name).'="'.htmlentities($val).'"';
	}
}