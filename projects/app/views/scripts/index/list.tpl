<?php
/**
Список услуг, поисковая выдача.
Вставляется в страницу с результатами поиска
и возвращается в ответ на ajax запросы для вставку внутрь страницы
*/
// хеш с данными для формы бронирования
$booking = $this->bookingContext;
if(! empty($booking))
	$booking = '#'.$booking;
// передаем фильтрам новое состояние фасетов
// для первой старнгицы выдачи, если она подгружена внутрь
$filter = htmlentities(json_encode($this->filters));
$search = $this->search;
$seo = $this->seo ?? (object)[];
?>
  <div
    class="service-list-wrapper"
    data-filter="<?= $filter ?>"
    data-total="<?=$this->total ?? 0 ?>"
    data-title="<?= $this->seo->title ?? '' ?>"
  >
    <div class="search-header">
      <h1 class="search-title">
      <?= isset($seo->header) && $seo->header ? $seo->header : L('search-result-header-'.$search->type) ?>
        <span class="search-found"><?= $this->total ?: '' ?></span>
      </h1>
      <?php if (isset($this->seo->text_1)) { ?>
            <div><?= $seo->text_1 ?></div>
      <?php } ?>
      <?php
      if (!empty($this->list)) {
        ?>
        <div class="sortlimit clearfix col-xs-12 col row">
          <div class="sort list col-xs-12 col-lg-6 col">
          <?php foreach($this->sorts as $sort) { ?>
            <a href="<?= $sort->href ?>" class="val <?= $sort->active ? 'active' : ''?>"><?= $sort->name ?></a>
          <?php } ?>
          </div>
          <div class="limit list hidden-xs col-xs-12 col-lg-6 col">
            <span style="margin-right: 16px;"><?= L('search-result-sort-size') ?>:</span>
            <?php foreach($this->limits as $limit) { ?>
                <a href="<?= $limit->href ?>" class="val <?= $limit->active ? 'active' : ''?>"><?= $limit->name ?></a>
            <?php } ?>
          </div>
        </div>
        <?php
      } else { ?>
        <div class="search-notfound"><?= L('search-result-nofound') ?></div><?php
      } ?>
    </div>
    <?php
    $pageNum = ceil($this->total/$this->limit);
    if(!empty($this->list)) { ?>
      <div class="service-list row" data-ym-target="service-list"><?php
        foreach($this->list as $l){
          // язык отображения услуги
          $url = $this->url(['id'=>$l->id], $l->type).$booking;
          switch ($this->sort) {
            case 'price asc':
              $price = $l->_search->pricemin;
              break;
            case 'price desc':
              $price = $l->_search->pricemax;
              break;
            default:
              $price = $this->isPartner ? $l->price_partner : $l->price;
              break;
          }
          if(ServiceModel::isTrip($l->type)){
            $route = $this->currentRoute();
            $img = empty($l->_rimg[$route]) ? $l->_img : $l->_rimg[$route];
          ?>
            <div class="service tour col-xs-12 col">
              <a href="<?= $url ?>" data-ym-target="image">
                <div class="img cover" style="background-image:url(<?= $img ?>)">
                <!--<div class="tour-rate">
                  <div>7,8</div>
                </div>-->
                </div>
              </a>
              <div class="info"><?php
                if($l->rating) { ?>
                  <div class="stars" data-ym-target="stars"><?php
                    for($i = 0; $i < $l->rating; $i++)
                    { ?>
                      <span></span><?php
                    } ?>
                  </div><?php
                } ?>
                <div class="name" data-ym-target="name"><?= $l->_name->ru ?></div>
                <div class="days" data-ym-target="days"><?= $l->_duration ?></div>
                <div class="location-and-language">
                  <div class="location" data-ym-target="location">
                    <span class="icon"></span>
                    <span><?= LF($l->_target) ?></span>
                  </div>
                  <div class="language" data-ym-target="language">
                    <span class="icon"></span>
                    <span>EN, FR</span>
                  </div>
                </div>
                <div class="sale">
                  <a href="<?= $url ?>" class="btn-split" data-ym-target="price">
                    <span class="curr-block"><?= 'От '.$price.' ₽' ?></span>
                  </a>
                </div>
                <div class="teaser-and-options row">
                  <div class="teaser-wrapper col-xs-6 col-lg-8 col" data-ym-target="teaser"><?php
                    if(! empty($l->teaser)){
                      // ограничимваем длину текста тизера
                      $teaser = prepareTeaser(LF($l, 'teaser'), 15);
                      ?><ul class="teaser"><?php
                        foreach ($teaser as $line){ ?><li><?= $line ?></li><?php
              }
              ?></ul><?php
            }
            ?>
            </div>
            <div class="options-wrapper col-xs-6 col-lg-4 col">
              <div class="select-options">
                <?php
                if($l->type == 'tour'){ ?>
                <a href="<?= $url ?>" data-ym-target="tour-accommodations"><?= L('tour-accommodations') ?></a>
                <?php }  else if($l->type == 'excursion'){ ?>
                <a href="<?= $url ?>" data-ym-target="excursion-more"><?= L('excursion-more') ?></a>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div><?php
      }else{
        $this->escortCard($l, $this->isPartner);
      }
    }
      ?></div>
      <?php
      if ($pageNum > 1) { ?>
        <div class="list-navigation hidden-xs hidden-sm">
          <div class="bx-controls-direction big">
            <a class="bx-prev big <?php if(!$this->prev) echo 'disabled' ?> " <?php if($this->prev) { ?>  href="<?= $this->prev ?>" <?php } ?>>Prev</a>
            <?php
            $firstIndex = $this->page > 3 ? $this->page + 2 > $pageNum ? $pageNum > 4 ? $pageNum - 4 : $pageNum - 3 : $this->page - 2 : 1;
            $lastIndex = $pageNum <= $firstIndex + 4 ? $pageNum : $firstIndex + 4;

            foreach($this->pages as $page) { ?>
              <a
                href="<?= $page->href ?>"
                class="btn-num <?= $page->name ?> <?= $page->name == $this->page ? 'active' : '' ?>"
              ><span><?= $page->name ?></span></a>
            <?php } ?>
            <a class="bx-next big <?php if(!$this->next) echo 'disabled' ?> " <?php if($this->next) { ?>  href="<?= $this->next ?>" <?php } ?> >Next</a>
          </div>
          <div class="list-next big">
            <?php
            if($this->next ){
            $text = L('search-result-next');
            ?>
            <a class="btn-next" href="<?= $this->next ?>" title="<?= $text ?>">
              <?= L('search-result-showresults') ?>
            </a><?php
            }
            ?>
          </div>
        </div>
        <div class="list-navigation hidden-md hidden-lg">
        <div class="bx-controls-direction small">
          <a class="bx-prev small <?php if(!$this->prev) echo 'disabled' ?> " <?php if($this->prev) { ?>  href="<?= $this->prev ?>" <?php } ?>>Prev</a>
          <a class="bx-next small <?php if(!$this->next) echo 'disabled' ?> " <?php if($this->next) { ?>  href="<?= $this->next ?>" <?php } ?>>Next</a>
        </div>
        <div class="list-next small">
          <?php
          if($this->next ){
            $text = L('search-result-next');
            ?>
            <a class="btn-next" href="<?= $this->next ?>" title="<?= $text ?>">
              <?= L('search-result-showresults') ?>
            </a><?php
          }
          ?>
        </div>
      </div><?php
		  }
    }
    if (isset($seo->text_2)) {
        ?><div class="list-navigation" style="margin-top: 36px;"><div><?= $seo->text_2 ?></div></div><?php
    }
    ?>
  </div><?php
function prepareTeaser($text, $maxTeaser){
	$teaser = explode("\n", "$text");
	if(empty($maxTeaser))
		return $teaser;

	$len = 0;
	$lines = [];
	foreach ($teaser as $line){
		$newlen = $len + mb_strlen($line);
		if($len && $newlen > $maxTeaser) break;
		$len = $newlen;
		$lines[] = $line;
	}
	return $lines;
}
