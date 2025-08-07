<?php

class Base_View_Helper_EscortCard extends Zend_View_Helper_Abstract{


	public function escortCard($l, $isPartner){
		


		//$l->rating = 7.8;
		echo '<div class="service escort">';
		echo '<div class="img cover" style="background-image:url()">';
			echo '<div class="rating">'.$l->rating.'</div>';
		echo '</div>'; 
		
		$langs = [];
		foreach ($l->_langs as $lang) $langs[] = $lang->code;
		$name = ServiceModel::getTypeName($l->type).' '.implode(', ', $langs);

		echo '<div class="info">';
			echo '<div class="name">'.$name.'</div>'; 
			if(! empty($l->teaser)){
				$teaser = explode("\n", $l->teaser);
				echo '<ul class="teaser">';
				foreach ($teaser as $line)
					echo '<li>'.$line.'</li>';
				echo '</ul>'; 
			}
			$url = $this->view->url(['id'=>$l->id], $l->type);
			?><div class="sale"> 
				<a href="<?= $url ?>" class="btn-split">
					<span><?php 
						echo $isPartner ? $l->price_partner : $l->price; 
					?> ₽ </span>
				</a>
			</div>

		</div>
		</div><?php
	}
}
