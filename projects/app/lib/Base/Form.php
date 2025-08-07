<?php

/**
 * Все наши формы будут наследоваться от этого класса.
 */
class Base_Form extends Zend_Form{
	
	/**
	* Инициализация формы
	*/  
	public function init(){
		// Вызов родительского метода
		parent::init();
		$this->setMethod('post');
		$this->addElementPrefixPath('Base_Validator', 'Base/Validator/', 'validate');
		/*
		
		App_Head::js('/js/form.js');
		App_Head::css('/css/form.css');
		
		// префиксы для самописных элементов, валидаторов, фильтров и декораторов.
		$this->addElementPrefixPath('App_Validate', 'App/Validate/', 'validate');
		$this->addElementPrefixPath('App_Filter', 'App/Filter/', 'filter');
		$this->addElementPrefixPath('App_Form_Decorator', 'App/Form/Decorator/', 'decorator');
		$this->addPrefixPath('App_Form_Decorator', 'App/Form/Decorator/', 'decorator');
		
		
		
		*/
	
		//$this->setAttrib('class', 'form-horizontal'); // Bootstrap Form

		$this->clearDecorators();
		$this->addDecorator(new DecoratorFormErrors());

		$this->addDecorators(array(
			'FormElements',
			'Form',
        ));
		$this->setAttrib('class', 'clearfix');
		
	}

	private $horizontal;
	public function setHorizontal(){
		$this->horizontal = true;
		$this->setAttrib('class', 'form-horizontal');

	}

	
	public function populateObject(stdClass $vars){
		$this->populate((array)$vars);
	}


	public function addHiddenField($name, $value = null){
		$element = new Zend_Form_Element_Hidden($name, array(
			'value'=> $value,
			'decorators' => array('ViewHelper')
		));
		$this->addElement($element);
		return $element;
	}
	
	public function addHiddenFields($list){
		foreach($list as $k => $v)
			$this->addHiddenField($k, $v);
		return $this;
	}

	public function addStaticField($name, $label, $validator = null){ 
		$element = new Zend_Form_Element_Hidden($name, array(
			'required'    => true,
			'label'       => $label,
			//'filters'     => array('StringTrim', 'StripTags'),
		));
		//$element->autocomplete = 'off';
		if($validator != null){
			if(is_string($validator))
				$validator = Base_Validator_Regexp::getValidator($validator);
			$element->addValidator($validator);
		}
		$this->setInputDecorators($element);
		$this->addElement($element);
		return $element;
	}


    /**
     * @param string $name
     * @param string $label
     * @param null|string $validator
     * @param null|array $filters
     * @return Zend_Form_Element_Text
     * @throws Exception
     */
	public function addTextField($name, $label, $validator = null, $filters = null){
		$element = new Zend_Form_Element_Text($name, array(
			'required'    => true,
			'label'       => $label,
			'filters'     => $filters ?: array('StringTrim', 'StripTags'),
		));
		//$element->autocomplete = 'off';
		if($validator != null){
			if(is_string($validator))
				$validator = Base_Validator_Regexp::getValidator($validator);
			$element->addValidator($validator);
		}
		$this->setInputDecorators($element);
		$this->addElement($element);
		return $element;
	}
	public function addIntField($name, $label, $minmax = null){ 
		$e = $this->addTextField($name, $label, 'int');
		if($minmax){
			if(! isset($minmax['min'])) $minmax['min'] = -2147483648;
			if(! isset($minmax['max'])) $minmax['max'] = 2147483647;
			$e->addValidator(new Zend_Validate_Between($minmax));
		}
		return $e;

	}


	public function addEmailField($name, $label){ 
		return $this->addTextField($name, $label, 'email');
	}


	
	public function addListTextField($name, $label, $delimeter){ 
		$element = $this->addTextField($name, $label);
		$element->addDecorator(new Zend_Form_Decorator_Callback(array(
			'callback' => array('Base_Form', 'decorateListText'),
			'delimeter' => $delimeter,
		)));	
		$this->addElement($element);
		return $element;
	}

	public static function decorateListText($content, $element, array $options){
		$id = $element->getId();
		$delimeter = $options['delimeter'];
		$conf = 'delimeter: "'.$delimeter.'"';
		if(! empty($options['urls']))
			$conf .= ', urls: true';
		return '<script>
		$(function(){
			$("#'.$id.'").inputValueList({'.$conf.'});
		});
		</script>';
	}

	public function addListUrlField($name, $label, $delimeter){ 
		$element = $this->addTextField($name, $label);
		$element->addDecorator(new Zend_Form_Decorator_Callback(array(
			'callback' => array('Base_Form', 'decorateListText'),
			'delimeter' => $delimeter,
			'urls' => true
		)));	
		$this->addElement($element);
		return $element;
	}





	public function addDateField($name, $label){
		return $this->addDateTimeField($name, $label, 'L');
	}
	public function addTimeField($name, $label){
		return $this->addDateTimeField($name, $label, 'LT');
	}


	public function addDateTimeField($name, $label, $format = 'L LT'){
		$element = new Zend_Form_Element_Text($name, array(
			'required'    => true,
			'label'       => $label,
			'filters'     => array('StringTrim', 'StripTags'),
		));
		$this->setInputDecorators($element, 'ViewHelper', [['wrap' => 'HtmlTag'], ['tag' => 'div', 'style'=>'position:relative']]);
		$element->addDecorator(new Zend_Form_Decorator_Callback(array(
			'callback' => array('Base_Form', 'decorateDateTime'),
			'format' => $format
		)));	
		$this->addElement($element);
		return $element;
	}
	
	/*
	http://eonasdan.github.io/bootstrap-datetimepicker/
	Форматы:  L дата LT время http://momentjs.com/docs/#/displaying/format/
	*/
	public static function decorateDateTime($content, $element, array $options){
		$id = $element->getId();
		$format = $options['format'];
		

		$view = $element->getView();
		$libs = array(
			'/js/moment-with-locales.min.js',
			//'/admin/lib/bootstrap/js/transition.js',
			//'/admin/lib/bootstrap/js/collapse.js',
			'/js/bootstrap-datetimepicker.min.js',
		);
		$helper = $view->headScript();
		foreach ($libs as $js)
			$helper->appendFile($js, 'text/javascript');
		$helper->captureStart(); ?>
			$(function(){
				$("#<?php echo $id; ?>").datetimepicker({
					sideBySide:true,
					locale: "ru",
					format:"<?php echo $format; ?>"
				});
			})
		<?php
		$helper->captureEnd();



		$helper = $view->headLink();
		$helper->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
		return '';
		/*
		// формат: L дата LT время 
		return '<script>
		$(function(){
			$("#'.$id.'").datetimepicker({
				locale: "ru",
				format:"'.$format.'"
			});
		})
		</script>';
		*/

	}



	public function addDateTimePeriodField($name, $label, $startPrefix, $endPrefix){
		$d1 = $this->addDateField($startPrefix.'date', 'с');
		$t1 = $this->addTimeField($startPrefix.'time', ''); 
		$d2 = $this->addDateField($endPrefix.'date', 'по ');
		$t2 = $this->addTimeField($endPrefix.'time', '');
		$d1->placeholder = $d2->placeholder = 'Дата';
		$t1->placeholder = $t2->placeholder = 'Время';
		$elements = array($d1, $t1, $d2, $t2);

		$this->addDisplayGroup($elements, $name);
		$group = $this->getDisplayGroup($name);
		$group->setDecorators(array(
			'FormElements',
			new DecoratorHtml(array('html' => '<label>'.$label.'</label>', 'placement'=>'prepend')),
			array(array('grouprow' => 'HtmlTag'), array('tag' => 'div', 'id'=>$name, 'class'=>'form-group form-group-inline')),
		)); 
		return $group;
	}
	public function addDatePeriodField($name, $label, $startPrefix, $endPrefix){
		$d1 = $this->addDateField($startPrefix.'date', 'с');
		$d2 = $this->addDateField($endPrefix.'date', 'по ');
		$elements = array($d1,$d2);

		$this->addDisplayGroup($elements, $name);
		$group = $this->getDisplayGroup($name);
		$group->setDecorators(array(
			'FormElements',
			new DecoratorHtml(array('html' => '<label>'.$label.'</label>', 'placement'=>'prepend')),
			array(array('grouprow' => 'HtmlTag'), array('tag' => 'div', 'id'=>$name, 'class'=>'form-group form-group-inline')),
		)); 
		return $group;
	}


	public function addPasswordField($name, $label){
		$element = new Zend_Form_Element_Password($name, array(
			'required'    => true,
			'label'       => $label,
			'maxlength'   => '30',
			'filters'     => array('StringTrim'),
			//'description' => 'Требуется не менее 4 латинских букв или цифр (A-Z,a-z,0-9)',
		));
		$this->setInputDecorators($element);
		$element->addValidator(Base_Validator_Regexp::getValidator('password'));
		$this->addElement($element);
		return $element;
	}
	public function addCheckbox($name, $label, $value = 1){
		$element = new Zend_Form_Element_Checkbox($name, array(
			'required'    => false,
			'label'       => $label,
		));
		$element->setDecorators(array(
			'ViewHelper', 
			array(array('desc' => 'Callback'), array('callback' => array('Base_Form', 'decorateCheckboxLabel'))),
			array(array('lbl' => 'HtmlTag'), array('tag' => 'label')),
			array(array('wrap' => 'HtmlTag'), array('tag' => 'div', 'class'=>'checkbox')),
		));
		$this->addElement($element);
		return $element;
	}
	public static function decorateCheckboxLabel($content, $element, array $options){
		return $element->getLabel();
	}

	public function addSubmitButton($name, $label, $class ='btn-primary', $pullright = true){
		$class .= ' btn';
		if($pullright)
			$class .= ' pull-right';
		//echo ' <code>11</code> ';
		$element = new Zend_Form_Element_Submit($name, array(
			'label' => $label,
			'decorators' =>array('ViewHelper'),
			'class' => $class,
		));
		//echo ' <code>22</code> ';
		$this->addElement($element);
		return $element;
	}


	public function addSelect($name, $title, $options){
		$element = new Zend_Form_Element_Select($name, array(
			'required'    => true,
			'label'        => $title,
			'multiOptions' => $options,
		));
		//$element->autocomplete = 'off';
		//$element->getDecorator('Label')->setRequiredSuffix('');
		$this->setInputDecorators($element);
		$this->addElement($element);
		return $element;
	}

	public function addMultiCheckbox($name, $title, $options){
		$element = new Zend_Form_Element_MultiCheckbox($name, array(
			'required'    => true,
			'label'        => $title,
			'multiOptions' => $options,
			'class' => 'checkbox',
			'separator' => ''

			
		));
		$decs = array(
			array(array('view' => 'ViewHelper')),
			array(array('wrap' => 'HtmlTag'), array('tag' => 'div',  'class'=>'multicheckbox')),
			array(array('label' => 'Label'), array()),
			array(array('desc' => 'Callback'), array('callback' => array('Base_Form', 'decorateDescription'))),
			array(array('err' => 'Callback'), array('callback' => array('Base_Form', 'decorateErrors'))),
		);
		$element->setDecorators($decs);
		$element->addDecorator(new DecoratorFormGroup());


		$this->addElement($element);
		return $element;
	}

	public function addMultiRadio($name, $title, $options){
		$element = new Zend_Form_Element_Radio($name, array(
			'required'    => true,
			'label'        => $title,
			'multiOptions' => $options,
			//'class' => 'checkbox',
			'separator' => ''

			
		));
		$decs = array(
			array(array('view' => 'ViewHelper')),
			array(array('wrap' => 'HtmlTag'), array('tag' => 'div',  'class'=>'multicheckbox')),
			array(array('label' => 'Label'), array()),
			array(array('desc' => 'Callback'), array('callback' => array('Base_Form', 'decorateDescription'))),
			array(array('err' => 'Callback'), array('callback' => array('Base_Form', 'decorateErrors'))),
		);
		$element->setDecorators($decs);
		$element->addDecorator(new DecoratorFormGroup());


		$this->addElement($element);
		return $element;
	}

	
	public static function decorateMultiCheckbox($content, $element, array $options){
		$name = $element->getName();
		$view = $element->getView();
		$html = '';
		foreach($element->getMultiOptions() as $val => $label){
			$html .= '<label class="checkbox-inline">';
  			$html .= $view->formCheckbox($name, $val, array());
			$html .= ' '.$label.'</label>';
		}
		return $html;
	}








	public function addFileField($name, $label){
		$element = new Zend_Form_Element_File($name, array(
			'required'    => true,
			'label'       => $label,
			//'description' => 'Требуется не менее 4 латинских букв или цифр (A-Z,a-z,0-9)',
		));
		$this->setInputDecorators($element, 'File');
		$this->setAttrib('enctype', 'multipart/form-data');
		$this->addElement($element);
		return $element;

	}

	public function addTextAreaField($name, $label){
		$element = new Zend_Form_Element_Textarea($name, array(
			'required'    => true,
			'label'       => $label,
			'rows'        => 3,
			'filters'     => array('StringTrim'),
		));
		$this->setInputDecorators($element);
		$this->addElement($element);
		return $element;
	}


	

	public function addHtmlField($name, $label){
		$element = new Zend_Form_Element_Textarea($name, array(
			'required'    => true,
			'label'       => $label,
			'filters'     => array('StringTrim'),
		));
		$this->setInputDecorators($element);
		$element->addDecorator(new Zend_Form_Decorator_Callback(array('callback' => array('Base_Form', 'decorateHtmlEdit'))));	
		$this->addElement($element);
		return $element;
	}

	public static function decorateHtmlEdit($content, $element, array $options){
		$scripts  = $element->getView()->headScript();
		$t = '?t='.time();
		$scripts->appendFile("/js/cms.js", 'text/javascript');
		$scripts->appendFile("/libs/ckeditor/ckeditor.js", 'text/javascript');
		return '<script>
		$(function(){
			$("#'.$element->getId().'").htmlEditor();
		})
		</script>';
	}






	/****** декорирование под bootstrap *******/


	private function setInputDecorators($element, $mainDecorator = 'ViewHelper', $wrapMainDecorator = null){
		//$element->setAttrib('autocomplete', 'off');
		$element->setAttrib('class', 'form-control');
		$list = array();
		$list[] = $mainDecorator;
		if($wrapMainDecorator)
			$list[] = $wrapMainDecorator;


		if($this->horizontal)
			$list[] = array(array('horizontal' => 'HtmlTag'), array('tag' => 'div',  'class'=>'col-sm-10'));
		if($this->horizontal)
			$list[] = array(array('label' => 'Label'), array('class' => 'col-sm-2 control-label'));
		else
			$list[] = 'Label';
		$list[] = array(array('desc' => 'Callback'), array('callback' => array('Base_Form', 'decorateDescription')));
		$list[] = array(array('errors' => 'Callback'), array('callback' => array('Base_Form', 'decorateErrors')));
		$element->setDecorators($list);
		$element->addDecorator(new DecoratorFormGroup());
	}
	public function addInputButtonDecorator($element, $name,  $label){

		$decorator = new Zend_Form_Decorator_Callback(array(
			'callback' => array('Base_Form', 'decorateInputButton'), 
			'name' => $name, 
			'label' => $label, 
		));
		$d = new Zend_Form_Decorator_HtmlTag(array('class' => 'input-group'));

		$list = $element->getDecorators();
		$res = array();
		foreach($list as $k => $v){
			$res[$k] = $v;
			if($k == 'Zend_Form_Decorator_ViewHelper'){
				$res['btn'] = $decorator;
				$res['btn_grp'] = $d;	
			}
		}
		$element->setDecorators($res);	
		
	}

	


	public static function decorateInputButton($content, $element, array $options){
		$name = $options['name'];
		$label = $options['label'];
		return '<span class="input-group-btn"><button class="btn btn-default" type="button" id="'.$name.'">'.$label.'</button></span>';
	}






	public static function decorateDescription($content, $element, array $options){
		$desc = $element->getDescription();
		if(empty($desc))
			return '';
		$id = $element->getId().'-describe';
		//$element->setAttrib('aria-describedby', $id); // не работает!
		return '<span id="'.$id.'" class="help-block">'.$desc.'</span>';
	}

	public static function decorateErrors($content, $element, array $options){
		$errors = $element->getMessages();
		if(empty($errors))
			return '';
		$id = $element->getId().'-error';
		$html = '';
		foreach($errors as $e)
			$html .=  '<span class="help-block">'.$e.'</span>';
		return $html;
	}

	public function appendHtml($html){
		$this->addDecorator(new DecoratorHtml(array('html' => $html)));
	}

	public function  __toString(){  
		try{ 
			/* 	
			if($this->horizontal){
				foreach ($this->getElements() as $e){
					$e->addDecorator(new Zend_Form_Decorator_HtmlTag(array(
						'tag' => 'div',  'class'=>'col-sm-10'

					)));
				}
			*/


			return parent::__toString();  
		}catch(Exception $e){  
			//$session = CurrentSession::getInstance();
			//if($session && $session->getAdmin())
			echo "<div style=color:red>Ошибка при отрисовке формы методом toString(ошибку видит только администратор):<pre>".$e."</pre></div>";
			return '<div>Извините, произошла ошибка приложения.</div>';  
		}
	}
	

}

class DecoratorFormGroup extends Zend_Form_Decorator_HtmlTag{
	public function render($content = ''){
		$class = $this->getOption('class').' form-group form-group-'.$this->getElement()->getName();
		if($this->getElement()->hasErrors())
			$class .= ' has-error';
		$this->setOption('class', $class);
		return parent::render($content);
	}
}




class DecoratorFormErrors extends Zend_Form_Decorator_Abstract{
	public function render($content){
		$form = $this->getElement();
		if(!$form instanceof Zend_Form)
			return $content;
		$view = $form->getView();
		if(null === $view)
			return $content;
		$errors = $form->getCustomMessages();
		if(empty($errors))
			return $content;
		$html = '';
		foreach($errors as $e)
			$html .=  '<span class="help-block">'.$e.'</span>';
		$html = '<div class="has-error">'.$html.'</div>';
		if($this->getPlacement() ==self::APPEND)
			return $content . $this->getSeparator() . $html;
		else
			return $html . $this->getSeparator() . $content;
		
	}
}



class DecoratorHtml extends Zend_Form_Decorator_Abstract{
	public function render($content){
		$html = $this->getOption('html');
		if($this->getPlacement() ==self::APPEND)
			return $content . $this->getSeparator() . $html;
		else
			return $html . $this->getSeparator() . $content;
		
	}
}



