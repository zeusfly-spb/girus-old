<?php
class Base_Pager{

	public $limit;
	public $offset;
	public $count;

	public $page;
	public $totalPages;

	public $prevPage;
	public $prevUrl;

	public $nextPage;
	public $nextUrl;



	public function __construct(array $opt){
		$urlfunc = $opt['url'];
		if(is_string($urlfunc)){
			$url = $urlfunc;
			$urlfunc = function($page) use ($url){
				return $page == 1 ? $url  : $url .'?page='.$page;
			};
		}
		$show = $opt['show'];
		$limit = $this->limit = $opt['limit'];
		$count = $this->count = $opt['count'];
		$page = $this->page = $opt['page'];
		if($count <= $limit){
			$this->page = 1;
			return;
		}
		// всего страниц
		$tail = $count % $limit;
		$total = (int)(($count - $tail) / $limit);
		if($tail > 0)
			$total++;
		$this->totalPages = $total;
		// номер последней страницы
		$last = $total - 1;
		// переходим в расчетах нумерации от 0
		$page--;
		// корректируем запрос
		if($page < 0) $page = 0;
		if($page > $last) $page = $last;
		$this->page  = $page + 1; 
		$this->offset  = $page * $limit; 

		if($page > 0){
			$this->prevPage = ($page - 1) + 1;
			$this->prevUrl =  $urlfunc($this->prevPage);
		}
		if($page < $last){
			$this->nextPage = ($page + 1) + 1;
			$this->nextUrl = $urlfunc($this->nextPage);
		}
		// сколько кнопок надо показывать
		$btnCount = $show * 2 + 1; 
		
		if($btnCount >= $total){
			// кнопок больше, чем у нас страниц
			$min = 0; 
			$max = $last;
		}else{
			// кнопок меньше, чем страниц
			$min = $page - $show;
			$max = $page + $show;
			// если вышли за диапазон, смещаем кнопки
			while($min < 0 && $max < $last){
				$min++;
				$max++;
			}
			while($max > $last && $min  > 0){
				$max--;
				$min--;
			}
		}
		$min++;
		$max++;
		$this->buttons = array();
		for($i = $min; $i <= $max; $i++)
			$this->buttons[(string)$i] = $urlfunc($i);
	}
}

