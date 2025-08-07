<?php



$this->placeholder('top')->captureStart();
echo $this->partial('index/search_form.tpl', ['search' => $this->search]);
$this->placeholder('top')->captureEnd();
$search = $this->search;
$cls = empty($this->list) ? 'notfound' : '';
?><div class="order-call-plate" data-ym-target="order-call-plate">
	<a href="javascript:void(0)" data-toggle="modal" data-target="#help-modal" onclick="openHelpModal()">
		<?= L('layout-modal-callrequest') ?>
	</a>
</div>
<div class="search-page <?= $cls ?>">
	<div class="search-results clearfix row"><?php
			// фильтры
		$this->headScript()->appendFile('/js/nouislider.min.js', 'text/javascript');
		$this->headLink()->appendStylesheet('/css/nouislider.min.css');
		// $this->headScript()->appendFile('/js/filters.js?t='.time());
    $this->headScript()->appendFile('/js/filters2.js?t='.time());
		$this->headLink()->appendStylesheet("/css/filters.css".'?t='.time());
		$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
		$this->headScript()->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
		$this->headScript()->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
		$filters = json_encode($this->filterConfig, JSON_UNESCAPED_UNICODE);
		?>
		<div class="filter filter-big hidden-xs" data-ym-target="filters-desktop">
			<div
        class="help-link-button"
        data-toggle="modal"
        data-target="#help-modal"
        onclick="openHelpModal()"
        data-ym-target="help"
      >
				<?= L('orderform-needhelpintoursearch') ?>
			</div>
      <?php
      foreach ($this->filters as $filter) {
        ?>
        <div
          class="group filter-kw-<?=$filter['keyword']?> filter-type-<?=$filter['type']?>"
          data-keyword="<?=$filter['keyword']?>"
          data-ym-target="filter-<?=$filter['keyword']?>"
          <?php if ($filter['type'] === 'range') {
            echo "data-filter='". json_encode($filter) ."' ";
          }?>
        >
          <div class="header"><?= $filter['name'] ?></div>
          <div class="field"
             data-ph-capture-attribute-filter-type="<?=$filter['type']?>"
             data-ph-capture-attribute-filter-name="<?=$filter['name']?>"
          >
            <?php if ($filter['type'] === 'multi') { ?>
              <div class="multy2">
                <div class="list-small">
                  <div class="multy">
                    <?php
					          $needCollapse = false;
                    foreach ($filter['items'] as $i => $item) {
                      $id = 'multi-'.$filter['keyword'].'-'.($item->id ?? '');
                      $ph = $this->posthog([
                        'filter-value' => $id,
                        'filter-value-name' => $item->name ?? "",
                        'filter-checked' => $item->checked ?? false,
                      ]);
                      if (isset($item->toggle)) {
                        $needCollapse = true;
                        ?><a class="toggle">Показать все <?= count($filter['items']) - 1 ?></a><?php
					            } elseif (!$item->available && !$item->checked) {
                        ?>
                        <a class="item disabled" id="<?= $id ?>" <?= $ph ?>>
							            <?= $item->name ?>
                        </a>
                        <?php
					            } else {
                        ?>
                        <a
                          class="item <?= $item->checked ? 'checked' : ''?>"
                          href="<?= $item->href ?>"
                          id="<?= $id ?>"
							            <?= $ph ?>
                        >
                          <?= $item->name ?>
                        </a>
                        <?php
                      }
                    }
                    if ($needCollapse) {
						          ?><a class="collapse" data-ym-target="collapse">Свернуть</a><?php
					          }
                  ?>
                  </div>
                </div>
              </div>
            <?php } else if ($filter['type'] === 'range') { ?>
              <div class="range">
                <?php if ($filter['inputType'] !== 'date') { ?>
                  <div class="range-slider noUi-horizontal" data-ym-target="slider"></div>
                <?php } ?>
                <input
                  type="text"
                  class="placeholder-toggle"
                  data-edge="min"
                  placeholder="<?= $filter['min'] ?? '' ?>"
                  value="<?= $filter['minval'] ?? '' ?>"
                /><span></span><input
                  type="text"
                  data-edge="max"
                  class="placeholder-toggle"
                  placeholder="<?= $filter['max'] ?? '' ?>"
                  value="<?= $filter['maxval'] ?? '' ?>"
                />
              </div>
			      <?php } ?>
          </div>
        </div>
      <?php
      }
      ?>
      <div class="footer">
        <a href="<?= $this->resetUrl ?>" class="reset" data-ym-target="reset-filter">Сбросить настройки</a>
      </div>
		</div>
		<?php

			// выдача
		echo $this->render('index/list.tpl');

		// оверлей для для загрузки
		?><div class="loading-overlay"></div>

	</div>
	<?php
		$this->headScript()->appendFile('/js/masonry.pkgd.min.js');
		?><script><?php $this->jsStart(); ?>
		$(function(){
      return;
			var masonry = $('.service-list ').masonry({
				itemSelector: '.service',
				gutter: 30,
				resize: true
			});

			setTimeout(function() {
				masonry.masonry('layout');
			}, 500)

			$('[data-sort]').click(function(e){
				var val = $(this).data('sort')
				$('.site-search input[name="sort"]').val(val)
				$('.site-search form').submit();
			})
		})
		<?php $this->jsEnd(); ?></script>
	<div
    class="filters-button hidden-sm hidden-md hidden-lg"
    data-toggle="modal"
    data-target="#filters-modal"
    data-ym-target="open-filters-button"
  >
		<div class="button-text">Фильтры</div>
		<div class="button-icon"></div>
	</div>
	<section id="filters-modal" class="container modal fade" data-ym-target="filters-modal">
		<div class="menu">
			<div>
				<div class="side-menu-wrapper">
					<h2>Фильтры</h2>
				</div>
				<div class="close-area hidden-md hidden-lg">
					<span class="close" data-dismiss="modal"></span>
				</div>
			</div>
			<div>
				<div
          class="help-link-button"
          data-toggle="modal"
          data-target="#help-modal"
          onclick="openHelpModal()"
          data-ym-target="help"
        >
					<?= L('orderform-needhelpintoursearch') ?>
				</div>
				<div class="side-menu-wrapper">
					<div class="filter-modal filter filter-small"></div>
				</div>
			</div>
		</div>
	</section>
</div>

<style>
	.content-section{
		margin: 0;
	}

	.help-link-button{
		font-style: normal;
		font-weight: 600;
		font-size: 12px;
		line-height: 14px;
		text-align: center;
		letter-spacing: 0.01em;
		text-transform: uppercase;
		color: #FF6F1E;
		background: rgba(255,111,30,.08);
		border-radius: 5px;
		cursor: pointer;
		padding: 18px;
		margin: 27px 0;
	}

	#filters-modal .menu{
		background: #fff;
		padding: 23px 18px 72px;
	}

	#filters-modal .menu>div:first-child{
		display: flex;
		flex-direction: row;
	}

	#filters-modal .burger-menu{
		margin-right: 24px;
	}

	#filters-modal .burger-menu span{
		width: 16px;
		border: 1px solid #B8B8BB;
	}

	#filters-modal .side-menu-wrapper{
		flex:1;
	}

	#filters-modal .side-menu-wrapper h2{
		font-style: normal;
		font-weight: bold;
		font-size: 15px;
		line-height: 18px;
		letter-spacing: 0.02em;
		color: #20244A;
		margin-top: 11px;
	}

	#filters-modal .close-area{
		padding-top: 13px;
	}

	#filters-modal .close-area .close{
		width: 13px;
		height: 13px;
	}

	.filters-button{
		position: fixed;
		right: 18px;
		bottom: 18px;
		background: #FF6F1E;
		border-radius: 5px;
		padding: 18px 40px;
		z-index: 9999;
	}

	.filters-button .button-text{
		font-style: normal;
		font-weight: 600;
		font-size: 12px;
		line-height: 14px;
		text-align: center;
		letter-spacing: 0.01em;
		text-transform: uppercase;
		color: #FFFFFF;
		position: relative;
	}

	.filters-button .button-text::after{
		content: '';
		position: absolute;
		right: -30px;
		top: -5px;
		width: 24px;
		height: 24px;
		background: url("/img/i/filters.svg") no-repeat center;
	}

	.search-page{
		position: relative;
		padding: 0 18px;
		margin-bottom: 52px;
	}

	.search-title {
		margin: 60px 0 15px;
		font-style: normal;
		font-weight: 800;
		font-size: 19px;
		line-height: 23px;
		color: #20244A;
	}

	.search-found{
		display: inline-block;
		color: #AAA;
	}

	.sortlimit{
		margin-bottom: 5px;
		color: #8D90A9;
	}

	.sortlimit .list > .val {
		display: inline-block;
		margin-right: 15px;
	}

	.sortlimit .list > .val:last-child{
		margin-right: 0;
	}

	.sortlimit .val{
    color: #8D90A9;
    text-decoration: none;
		font-style: normal;
		font-weight: normal;
		font-size: 12px;
		line-height: 35px;
		cursor: pointer;
		transition: color .3s cubic-bezier(.25, .8, .25, 1);;
	}

	.sortlimit .val.active{
		font-weight: 500;
		color: #FF6F1E;
	}

	.sortlimit .val:hover{
		color: #FF6F1E;
		cursor: pointer;
	}

	.search-results{
		Qmargin:70px 0 0;
		position: relative;
	}

	.loading-overlay{
		position: absolute;
		left: 0; right: 0; top:0; bottom: 0;
		z-index: 900;
		background:#fff;
		opacity: 0;
		transition: opacity 0.5s;
		visibility: hidden;
	}

	.search-results.loading .loading-overlay{
		visibility: visible;
		opacity: 0.5;
	}

	.service{
		margin-bottom: 13px;
		background: #FFFFFF;
		box-shadow: 0px -1px 22px rgb(0 0 0 / 9%);
		border-radius: 10px;
	}

	.service .img{
		height: 137px;
		border-radius: 10px 10px 0 0;
		position: relative;
		background-position: center;
		background-size: cover;
		background-repeat: no-repeat;
	}

	.service .img .tour-rate{
		width: 56px;
		height: 56px;
		position: absolute;
		left: 17px;
		top: 17px;
		background: #91E45D;
		-webkit-border-radius: 50%;
		-moz-border-radius: 50%;
		border-radius: 50%;
		font-style: normal;
		font-weight: 600;
		font-size: 22px;
		line-height: 26px;;
		text-align: center;
		letter-spacing: -0.03em;
		color: #FFFFFF;
	}

	.service .img .tour-rate>div{
		position: relative;
		top: 50%;
		-ms-transform: translateY(-50%);
		transform: translateY(-50%);
	}

	.service .info{
		padding: 13px 14px 14px 18px;
	}

	.service .info .stars>span{
		display: inline-block;
		width: 16px;
		height: 16px;
		background: url("/img/i/star.svg") no-repeat center;
	}

	.service .info .name{
		font-style: normal;
		font-weight: 600;
		font-size: 14px;
		line-height: 17px;
		letter-spacing: 0.01em;
		color: #20244A;
	}

	.service .info .days {
		font-style: normal;
		font-weight: normal;
		font-size: 12px;
		line-height: 30px;
		color: #8D90A9;
	}

	.service .info .location-and-language{
		font-style: normal;
		font-weight: 500;
		font-size: 12px;
		line-height: 26px;
		color: #20244A;
		margin-bottom: 20px;
	}

	.service .info .location-and-language>div,
	.service .info .location-and-language .icon{
		display: inline-block;
	}

	.service .info .location-and-language span + span{
		vertical-align: text-bottom;
		margin-left: 5px;
	}

	.service .info .location{
		margin-right: 14px;
	}

	.service .info .location .icon{
		width: 13px;
		height: 22px;
		background: url("/img/i/location_mark.svg") no-repeat center;
	}

	.service .info .language .icon{
		width: 21px;
		height: 21px;
		background: url("/img/i/text_bubble.svg") no-repeat center;
	}

	.service .info .curr-block{
		font-style: normal;
		font-weight: bold;
		font-size: 20px;
		line-height: 24px;
		color: #20244A;;
	}

	.service .info .params > div{
		display: inline-block;
		margin-right: 30px;
	}

	.service .info .params i{
		margin-right: 15px;
	}

	.service .info .sale{
		margin-bottom: 15px;
	}

	.service .info .sale a{
		text-decoration: none
	}

	.service .info .teaser{
		padding-left: 0;
		list-style: none;
		font-style: normal;
		font-weight: normal;
		font-size: 12px;
		line-height: 19px;
		color: #8D90A9;
		overflow: hidden;
		text-overflow: ellipsis;
		display: -webkit-box;
		-webkit-line-clamp: 7;
		line-clamp: 7;
		-webkit-box-orient: vertical;
		padding-right: 10px;
	}

	.service .info .select-options{
		cursor: pointer;
		text-align: right;
	}

	.service .info .select-options a{
		max-width: 155px;
		border: 1px solid #FF6F1E;
		box-sizing: border-box;
		border-radius: 5px;
		display: inline-block;
		padding: 10px;
		font-style: normal;
		font-weight: 600;
		font-size: 12px;
		line-height: 14px;
		text-align: center;
		letter-spacing: 0.01em;
		text-transform: uppercase;
		color: #FF6F1E;
		text-decoration: none;
		cursor: pointer;
	}

	.list-navigation{
		position: relative;
		box-shadow: none;
		background: transparent;
		border: none;
		margin-top: 5px;
		display: flex;
		flex-direction: row;
		justify-content: space-between;
	}

	.list-navigation .bx-controls-direction{
		display: flex;
		flex-direction: row;
	}

	.list-navigation .bx-controls-direction a{
		display: inline-block;
		background: #FF6F1E;
		width: 50px;
		border-radius: 5px;
		height: 50px;
		filter: drop-shadow(0px 0px 13px rgba(0, 0, 0, 0.12));
		z-index: 100;
		text-indent: -9999px;
	}

	.list-navigation .bx-controls-direction a.btn-num {
		background: #fff;
		color: #8D90A9;
		font-style: normal;
		font-weight: 500;
		font-size: 12px;
		line-height: 25px;
		margin-right: 5px;
		text-indent: 0;
		cursor: pointer;
		text-decoration: none;
		-webkit-transition: border .3s cubic-bezier(.25, .8, .25, 1);
		transition: border .3s cubic-bezier(.25, .8, .25, 1);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.list-navigation .bx-controls-direction a.btn-num.active,
	.list-navigation .bx-controls-direction a.btn-num:hover,
	.list-navigation .bx-controls-direction a.btn-num:focus,
	.list-navigation .bx-controls-direction a.btn-num:active{
		border: 1px solid #FF6F1E;
	}

	.list-navigation .bx-controls-direction a.btn-num:after{
		content: none;
	}

	.list-navigation .bx-controls-direction a::after{
		content: '';
		border: solid #fff;
		border-width: 0 2px 2px 0;
		display: inline-block;
		padding: 3px;
		position: absolute;
		top: 20px;
		left: 22px;
		transform: rotate(135deg);
		-webkit-transform: rotate(135deg);
	}

	.list-navigation .bx-controls-direction a.bx-prev{
		margin-right: 8px;
	}

	.list-navigation .bx-controls-direction a.bx-next{
		margin-left: 3px;
		position: relative;
	}

	.list-navigation .bx-controls-direction a.bx-next::after{
		left: 20px;
		transform: rotate(-45deg);
		-webkit-transform: rotate(-45deg);
	}

	.list-navigation .bx-controls-direction a.disabled
	{
		background: #fff;
	}

	.list-navigation .bx-controls-direction a.disabled::after{
		border: solid #8D90A9;
		border-width: 0 2px 2px 0;
	}

	.service-list {
		top: 41px;
		margin-bottom: 47px;
	}

	@media(min-width: 375px){
		.service .info .teaser{
			-webkit-line-clamp: 3;
			line-clamp: 3;
			padding-right: 20px;
		}
	}

	@media (min-width: 768px)
	{
		.service-list-wrapper{
			display: inline-block;
			width: calc(100% - 328px);
		}

		.help-link-button {
			margin: 67px 0 30px;
		}

		.search-title{
			margin: 76px 0 42px;
			font-size: 25px;
			line-height: 30px;
			display: inline-block;
		}

		.sortlimit{
			display: inline-block;
		}

		.sortlimit .val{
			font-size: 16px;
		}

		.sortlimit .list > div{
			margin-right: 27px;
		}

		.service-list{
			top: 8px;
			margin-bottom: 18px;
		}

		.service .info .teaser{
			margin-bottom: 0;
		}
	}

	@media (min-width: 992px)
	{
		.service .img {
			height: 294px;
			width: 305px;
			border-radius: 10px 0 0 10px;
			display: inline-block;
			float: left;
		}

		.service .info {
			padding: 18px 22px 25px 20px;
			display: inline-block;
			width: calc(100% - 305px);
		}

		.service .info .name {
			font-size: 20px;
			line-height: 24px;
			margin-top: 3px;
		}

		.service .info .days {
			font-size: 14px;
		}

		.service .info .location-and-language {
			font-size: 14px;
			line-height: 30px;
			margin-bottom: 30px;
			margin-top: 6px;
		}
	}

	@media(min-width: 1024px){
		.search-page {
			padding: 0 87px 0 18px;
		}
	}

	@media (min-width: 1200px)
	{
		.sortlimit .limit {
			text-align: right;
		}

		.service-list {
			top: 13px;
			margin-bottom: 23px;
		}
	}

	@media(min-width: 1280px)
	{
		.content-section{
			margin: 0 auto;
		}
	}

</style>

