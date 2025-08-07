<?php
$this->headScript()->prependFile($this->url([],'searchjs').'?t='.time());
$this->headScript()->appendFile('/js/search.js?t='.time());
$this->headLink()->appendStylesheet('/css/search.css?t='.time());

$services = [
	'tour' => L('search-form-bitton-tour'),
	'excursion'=>L('services-excursion-header')
];

$data = [];
$data['state'] = $this->search;
$data['lang'] = [
	'months' => LString::getMonths(),
	'wdays' => LString::getWeekDays(),
	'anydate' => LS('search-form-date-any'),
	'anytarget' => LS('search-form-target-any'),
	'ready' => LS('search-form-bitton-ready')
];

$data = json_encode($data, JSON_UNESCAPED_UNICODE);
$data = htmlentities($data);

$cls = $this->search->type;
$total = $this->total;

?>
<div class="search-wrapper col-xs-12 col">
	<div class="site-search <?= $cls ?>" data-search="<?= $data ?>">
		<div class="tabs"><?php
			foreach ($services as $key => $name) {
			?>
			<div class="tab <?= $key ?>">
				<a href="#"><?= $name ?></a>
			</div>
			<?php
			}
		?></div>
		<div class="search-form">
			<div class="search-controls clearfix"><?php
				$label = L('search-form-target-label');
				?>
				<div class="search-field">
					<div class="header">
						<?= L('search-form-target-header') ?>
					</div>
					<div class="search-target search-input dropdown" data-label="<?= $label ?>">
						<a class="dropdown-toggle" data-toggle="dropdown">
							<span class="value"><?= $label ?></span>
						</a>
						<ul class="dropdown-menu"></ul>
					</div>
					<div class="example">
						<?= L('search-form-target-placeholder') ?>
					</div>
				</div><?php
				$label = L('search-form-date-label');
				?>
				<div class="search-field">
					<div class="header">
						<?= L('search-form-date-header') ?>
					</div>
					<div class="search-date search-input dropdown" data-label="<?= $label ?>">
						<a class="dropdown-toggle" data-toggle="dropdown">
							<span class="value"><?= $label ?></span>
						</a>
						<div class="dropdown-menu"></div>
					</div>
					<div class="example">
						<?= L('search-form-date-placeholder') ?>
					</div>

					<!-- РЕЗУЛЬТАТЫ ПОИСКА ДЛЯ НОВОГО ДИЗАЙНА -->
					<!--<div class="results-count hidden-xs hidden-sm">-->
						<!--<span>Найдено 36 вариантов</span>-->
					<!--</div>-->

				</div>
				<div class="search-field input search-button">
                    <div class="header extended-search hidden-xs hidden-sm">
                        <a href="#">
                            <?= L('search-form-extended') ?>
                        </a>
                    </div>
                    <a href="#">
						          <?= L($cls === 'tour' ? 'search-form-bitton-tour' : 'search-form-bitton-excursion') ?>
                    </a>
                    <div class="example">
                        <?= L('search-form-bitton-tour') ?>
                    </div>
                </div>

				<!-- РЕЗУЛЬТАТЫ ПОИСКА ДЛЯ НОВОГО ДИЗАЙНА -->
				<!--<div class="results-count hidden-md hidden-lg">-->
					<!--<span>Найдено 36 вариантов</span>-->
				<!--</div>-->

				<div class="extended-search hidden-md hidden-lg">
					<a href="#">
						<?= L('search-form-extended') ?>
					</a>
				</div>
                </div>
            </div>
        </div>
    </div>

	<!-- СЧЕТЧИКИ ДЛЯ НОВОГО ДИЗАЙНА -->
	<?php if($total): ?>
	<div class="search-info-wrapper col-xs-12 col">
		<div>
			<span class="number-of"><?= $total->tour->count ?></span>
			<span><?= $total->tour->unit ?></span>
		</div>
		<div>
			<span class="number-of"><?= $total->excursion->count ?></span>
			<span><?= $total->excursion->unit ?></span>
		</div>
		<div>
			<span class="number-of"><?= $total->seller->count ?></span>
			<span><?= $total->seller->unit ?></span>
		</div>
		<div>
			<span class="number-of"><?= $total->target->count ?></span>
			<span><?= $total->target->unit ?></span>
		</div>
	</div>
	<?php endif; ?>
	<?php
    // тексты для JS
    $keys = [
        'search-form-target-any',
        'search-form-date-label',
        'search-form-bitton-tour',
        'search-form-bitton-excursion'
    ];
    $L = [];

    foreach($keys as $key)
        $L[$key] = LS($key);
    ?><script>
        window.L = <?= json_encode($L) ?>
    </script><?php
