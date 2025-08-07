$(function() {
  var THIN_SPACE = String.fromCharCode(8201);

  function loadData(url, callback) {
    if (url === document.location.href) {
      console.log('skip reload with same params');
      return;
    }
    var $searchResults = $('.search-results')
    $searchResults.addClass('loading');
    $.get(url).done(function(html){
      var res = $(html),
          $items = res.find('.service-list'),
          $nav = res.find('.list-navigation'),
          $searchHeader = res.find('.search-header'),
          $target = $('.service-list-wrapper');

      $target.empty().append($searchHeader).append($items).append($nav);
      var data = res.data('filter'),
          total = res.data('total'),
          title = res.data('title');

      data.forEach((filter) => {
        var $filter = $(".filter-kw-" + filter.keyword)
        if (filter.type === 'multi') {
          buildMultiFilter($filter, filter)
        } else if (filter.type === 'range') {
          if (filter.inputType === 'date') {
            setDateRange($filter, filter);
          } else {
            setNumRange($filter, filter);
          }
        }
      });
      $searchResults.removeClass('loading');
      history.replaceState({}, '', url);
      document.title = title;
      ymHit(url)
      if (callback) {
        callback({ total: total })
      }
    });
  }

  function buildMultiFilter($nodes, filter) {
    $nodes.each(function(i, n) {
      var $n = $(n),
          $container = $n.find('.multy');

      $container.empty();
      var needCollapse = false;
      for (let i = 0; i < filter.items.length; i++) {
        var item = filter.items[i],
            $item = $('<a />');

        if (item.toggle) {
          $item.addClass('toggle').text('Показать все ' + (filter.items.length - 1));
          needCollapse = true;
        } else {
          $item
            .addClass('item')
            .text(item.name)
            .attr('href', item.href)
            .toggleClass('checked', item.checked)
            .toggleClass('disabled', !item.available && !item.checked)
            .attr('id', ['multi', filter.keyword, item.id].join('-'))
          ;
        }
        $container.append($item);
      }
      if (needCollapse) {
        $container.append($('<a class="collapse">Свернуть</a>'));
      }
    });
  }
  var $searchModal = $('#filters-modal .filter-modal');
  $('.filter-big > .group').each(function(i, f) {
    $searchModal.append(f.cloneNode(true))
  });
  $searchModal.append($('.filter-big .footer').clone())

  function scrollToTitle() {
    $('.search-title')[0].scrollIntoView({behavior:'smooth', block:'start'});
  }

  function loadDataWithTooltip(url, $item) {
    loadData(url, function ({ total }) {
      showTooltip($item, total ? 'Найдено '+ total : 'Не найдено')
    });
  }

  $('.search-page').on('click', '.multy .item[href]', function(e) {
    var $item = $(this),
        index = $item.parent().children().index($item) + 1,
        kw = $item.closest('.group').data('keyword'),
        modalClass = ($item.closest('.filter-modal').length ? '.filter-modal ' : ''),
        selector =  modalClass + '.filter-kw-'+kw + ' .multy :nth-child('+index+')';

    e.preventDefault();
    if ($item.hasClass('disabled')) {
      return;
    }
    $item.toggleClass('checked')
    loadDataWithTooltip($(this).attr('href'), selector);
  }).on('click', '.list-navigation a[href], .sortlimit a[href], .reset[href]', function(e) {
    e.preventDefault();
    var $link = $(this);
    loadData($link.attr('href'), function() {
      scrollToTitle();
      $link.closest('.sort, .limit').find('.active').removeClass('active');
      $link.addClass('active');
      $('#filters-modal').modal('hide');
    });
  }).on('click', '.filter-type-multi .toggle', function() {
    $(this).closest('.group').toggleClass('expanded');
  }).on('click', '.filter-type-multi .collapse', function() {
    $(this).closest('.group').removeClass('expanded').get(0).scrollIntoView({behavior:'smooth', block:'start'});
  })

  function getNewUrl(p, v) {
    var url = new URL(document.location.href);
    if (v === undefined) {
      url.searchParams.delete(p)
    } else {
      url.searchParams.set(p, v)
    }
    url.searchParams.delete('offset');
    return url.toString();
  }

  var dateFormat = {
    ISO: "YYYY-MM-DD",
    ru: 'DD.MM.YYYY'
  };

  function setDateRange($nodes, filter) {
    $nodes.each(function(i, n) {
      var $n = $(n);
      $n.find('input').first().attr('placeholder', filter.min).val(filter.minval || '');
      $n.find('input').last().attr('placeholder', filter.max).val(filter.maxval || '');
    });
  }

  function normalizeRangeValues(filter, min, max) {

  }
  function formatRangeValue(filter, value) {
    var unit = filter.unit || '';
    if (unit && unit instanceof Array) {
      unit = declension(Number(value), unit)
    }
    return [splitNumChars(value), unit].join(THIN_SPACE);
  }

  function splitNumChars(value) {
    return String(value).split('').reverse().reduce(
      function (acc, v, i) {
        acc.push(v)
        if ((i+1) % 3 === 0) {
          acc.push(THIN_SPACE)
        }
        return acc;
      },
      []
    ).reverse().join('').trim()
  }

  function parseRangeValue(filter, value) {
    return Number(String(value).replace(/[^\d]+/g, ''))
  }

  function declension(num, w) {
    var w1 = w[0], w2 = w[1], w5 = w[2];
    if(num === 0) {
      return w5;
    }

    switch(num % 10){
      case 1:
        return ((num % 100) === 11 ? w5 : w1);
      case 2:
      case 3:
      case 4:
        var d = (num  % 100);
        return (d > 10 && d < 20 ? w5 : w2);
      default:
        return  w5;
    }
  }
  function setNumRange($nodes, filter) {
    $nodes.each(function(i, n) {
      var $n = $(n),
          $iMin = $n.find('input').first(),
          $iMax = $n.find('input').last(),
          $group = $n.closest('.group'),
          minVal = filter.minval || 0,
          maxVal = filter.maxval || 0,
          isLocked = filter.min === filter.max,
          minDisplayValue = minVal && !isLocked ? formatRangeValue(filter, minVal) : '',
          maxDisplayValue = maxVal && !isLocked ? formatRangeValue(filter, maxVal) : '',
          minPlaceholder = formatRangeValue(filter, filter.min),
          maxPlaceholder = formatRangeValue(filter, filter.max),
          oldFilter = $group.data('filter');

      $group.data('filter', filter);
      $iMin.attr('placeholder', minPlaceholder).val(minDisplayValue);
      $iMax.attr('placeholder', maxPlaceholder).val(maxDisplayValue);

      var slider = $n.find('.range-slider').get(0);
      if (isLocked) {
        slider.setAttribute('disabled', true);
      } else {
        slider.removeAttribute('disabled');
      }

      if (slider && slider.noUiSlider) {
        var newRange = {
          'min': Math.min(filter.min, oldFilter.min),
          'max': Math.max(filter.max, oldFilter.max),
        },
        newVal = [filter.minval || newRange.min, filter.maxval || newRange.max]
        slider.noUiSlider.updateOptions({
          start: newVal,
          range: newRange
        });
      }
    });
  }

  $('.filter-type-range').each(function(i, n) {
    var $n = $(n),
      filter = $n.data('filter'),
      $iMin = $n.find('input').first(),
      $iMax = $n.find('input').last(),
      $inps = $iMin.add($iMax);

    $iMin.data('prop', filter.keyword + 'min');
    $iMax.data('prop', filter.keyword + 'max');
    if (filter.inputType === 'date') {
      var onChange = function (e) {
          loadDataWithTooltip(
            getNewUrl(
              $(this).data('prop'),
              e.date ? e.date.format(dateFormat.ISO) : undefined
            ),
            $n.find('.header')
          );
      }

      $iMin.datetimepicker({
        locale: 'ru',
        format: 'L',
        useCurrent: false,
      }).on('dp.change', onChange);

      $iMax.datetimepicker({
        locale: 'ru',
        format: 'L',
        useCurrent: false,
        widgetPositioning: {
          horizontal: window.outerWidth < 700 ? 'right' : 'auto'
        }
      }).on('dp.change', onChange)
      setDateRange($n, filter);
    } else if (filter.inputType === 'number') {
      var slider = $n.find('.range-slider').get(0);
      $inps.on('change', function() {
        var $inp = $(this),
            prop = $inp.data('prop'),
            edge = $inp.data('edge'),
            filter = $inp.closest('.group').data('filter'),
            val = parseRangeValue(filter, $inp.val());
        $inp.val(formatRangeValue(filter, val));
        if (!val) {
          val = undefined
        } else {
          if (edge === 'min') {
            var max = filter.maxval || filter.max
            if (val <= filter.min) {
              val = undefined
            } else if (val > max) {
              val = max
            }
          } else {
            var min = filter.minval || filter.min
            if (val >= filter.max) {
              val = undefined
            } else if (val < min) {
              val = min
            }
          }
        }
        if (val === undefined) {
          $inp.val('')
        }
        loadDataWithTooltip(
          getNewUrl(prop, val),
          $n.find('.header'),
        )
      }).on('focus', function() {
        var $inp = $(this),
            edge = $inp.data('edge'),
            prop = $inp.data('prop'),
            filter = $inp.closest('.group').data('filter'),
            val = $inp.val() || filter[edge];
        $inp.val(splitNumChars(parseRangeValue(filter, val)));
      }).on('blur', function() {
        $(this).trigger('change')
      });
      noUiSlider.create(slider, {
        start: [filter.minval || filter.min, filter.maxval || filter.max],
        range: {
          'min': filter.min,
          'max': filter.max
        },
        step: 1,
        connect: true,
        format:  {
          from: function(value) {
            return parseInt(value);
          },
          to: function(value) {
            return parseInt(value);
          }
        }
      });

      slider.noUiSlider.on('slide', function(values, handle){
        var $inp = handle === 0 ? $iMin : $iMax,
          val = values[handle];
        $inp.val(formatRangeValue(filter, val));
      });

      slider.noUiSlider.on('change', function(values, handle){
        var $inp = handle === 0 ? $iMin : $iMax,
            val = values[handle];
        $inp.val(val).trigger('change');
      });
      setNumRange($n, filter);
    }
  });


  function hideTooltip() {
    $('.total-tooltip').animate(
      {opacity: 0}, 300, function(){
        $(this).remove();
      }
    );
  }
  var tooltipTimeout;
  function showTooltip(target, content) {
    if (typeof target === 'string') {
      target = $(target).get(0)
    }
    clearTimeout(tooltipTimeout);
    $('.total-tooltip').remove();
    $('<div class="total total-tooltip" title="В начало списка">')
      .append($('<div>').append(content))
      .prependTo(target)
      .click(function(e) {
        e.stopPropagation();
        e.preventDefault();
        $('#filters-modal').modal('hide');
        scrollToTitle();
        hideTooltip();
      })
    tooltipTimeout = setTimeout(hideTooltip, 2000);
  }
});
