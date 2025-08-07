(function(window, undefined) {
    var
        Girus        = window.Girus          || {},
        ELEMENT_NODE = document.ELEMENT_NODE || 1;

    // для всех виджетов
    var
        callbackCount = 0,
        apiHost       = Girus.apiUrl    || "getinrussia.ru",
        scriptHost    = Girus.scriptUrl || "getinrussia.ru";

    // для каждого виджета
    var noServiceStub;

    Girus.init = function(config) {
        noServiceStub = config.no_service_stub || {};
    };

    function getServiceblockWidgetParams(targetDOM) {
        var config = {};
        ["partnerid", "type", "target", "block_count", "img_width", "info_width",
            "header_color", "link_color", "button_color", "button_text_color", "layout"
        ].forEach(function(p){
            config[p] = null;
            var a = "data-" + p;
            if (targetDOM.hasAttribute(a)) {
                config[p] = targetDOM.getAttribute(a);
            }
        });

        return config;
    }

    function renderServiceblockWidget(targetDOM, config) {
        var
            partnerid     = config.partnerid,
            type          = config.type,
            target        = config.target,
            block_count   = config.block_count,
            img_width     = parseInt(config.img_width),
            img_margin    = 20,
            info_width    = parseInt(config.info_width),
            header_color  = config.header_color,
            link_color    = config.link_color,
            button_color  = config.button_color,
            button_text_color  = config.button_text_color,
            layout        = 'girus_' + config.layout,
            noServiceStub = config.noServiceStub,
            callback      = "girusAjax" + callbackCount++;

        targetDOM.style.display = "none";

        window[callback] = function(json) {
            var
                widgetHtml = "",
                widgetDiv = document.createElement("div"),
                widget    = json.widget      || {},
                services  = widget.items     || [],
                more_href = widget.more_href || null;

            widgetDiv.className = targetDOM.className;
            widgetDiv.id = "girus_widget_id_" + targetDOM.id;

            // нет предложений и не настроена заглушка
            if (! services.length && ! noServiceStub) {
                return;
            }

            targetDOM.parentNode.insertBefore(widgetDiv, targetDOM);

            // если есть предложения или есть заглушка, внедрим
            // стандартный стиль виджета
            if (services.length > 0 || noProductStub) {
                addCssLink("girus-std-widget-css", "//" + scriptHost + "/embed/css/widget.css");
            }

            if (services.length > 0) {
                var img_height = Math.round(parseInt(img_width) * 0.75);
                widgetHtml += '<style>';
                widgetHtml += '.girus_widget .girus_vertical {width: ' + (img_width + info_width + img_margin) + 'px;}\n';
                widgetHtml += '.girus_widget .girus_horizontal .girus_block {width: ' + Math.max(img_width, info_width) + 'px;}\n';
                widgetHtml += '.girus_widget .girus_container .girus_block .girus_img {width: ' + img_width + 'px; height: ' + img_height + 'px;}\n';
                widgetHtml += '.girus_widget .girus_horizontal .girus_info {width: ' + Math.max(img_width, info_width) + 'px; height: ' + img_height + 'px;}\n';
                widgetHtml += '.girus_widget .girus_vertical .girus_info {width: ' + info_width + 'px; height: ' + img_height + 'px}\n';
                widgetHtml += '.girus_widget h1 {color: ' + header_color + ' !important;}\n';
                widgetHtml += '.girus_widget .girus_extra {color: ' + link_color + ' !important;}\n';
                widgetHtml += '.girus_widget .girus_more {background-color: ' + button_color + ' !important; color: ' + button_text_color + ' !important;}\n';
                widgetHtml += '</style>';
                widgetHtml += '<div class="girus_widget">';
                    widgetHtml += '<div class ="girus_banner">';
                        widgetHtml += '<a href="//' + scriptHost + '">';
                            widgetHtml += '<img src="//' + scriptHost + '/embed/img/logo.svg" alt="Get in Russia"/>';
                            widgetHtml += '<div>Get in Russia. Твой личный гид по Росии</div>';
                        widgetHtml += '</a>';
                    widgetHtml += '</div>';
                    widgetHtml += '<div class="girus_container ' + layout + '">';

                    services.forEach(function(p){
                        widgetHtml += '<div class="girus_block">';
                            widgetHtml += '<a href="' + p.href + '">';
                                widgetHtml += '<div class="girus_img" style="background-image:url('+p.img+')" title="' + escapeHtml(p.target) + '"/></div>';
                            widgetHtml += '</a>';
                            widgetHtml += '<div class="girus_info">';
                                widgetHtml += '<div class="girus_header">';
                                    widgetHtml += '<h1>' + p.target + '</h1>';
                                    widgetHtml += '<div class="girus_duration">' + escapeHtml(p.duration) + '</div>';
                                widgetHtml += '</div>';
                                widgetHtml += '<div class="girus_description">' + escapeHtml(p.description) + '</div>';
                                widgetHtml += '<div class="girus_footer">';
                                    widgetHtml += '<div class="girus_price">от ' + p.price + ' ₽</div>';
                                    widgetHtml += '<a class="girus_extra" href="' + p.href + '">Подробнее</a>';
                                widgetHtml += '</div>';
                            widgetHtml += '</div>';
                        widgetHtml += '</div>';
                    });
                    widgetHtml += '</div>';
                    widgetHtml += '<a class="girus_more" href="' + more_href + '">Больше предложений</a>';
                widgetHtml += '</div>';
                widgetDiv.innerHTML = widgetHtml;
            } else if (noServiceStub) {
                var rNodes = [];
                var addScript = function(nodes) {
                    nodes.forEach(function(node){
                        if (node.nodeType === ELEMENT_NODE) {
                            if (node.tagName && node.tagName.toUpperCase() === "SCRIPT" && (node.src || node.text) ) {
                                var script = document.createElement("script");
                                script.type = "text/javascript";
                                if (node.src) {
                                    script.src = node.src;
                                    if (node.async)
                                        script.async = node.async;
                                } else {
                                    script.text = node.text;
                                }

                                var entry = document.getElementsByTagName("script")[0];
                                entry.parentNode.insertBefore(script, entry);

                                rNodes.push(node);
                            }
                            if (node.hasChildNodes()) {
                                addScript(node.childNodes);
                            }
                        }
                    });
                }
                widgetHtml = noServiceStub;
                widgetDiv.innerHTML = widgetHtml;
                addScript(widgetDiv.childNodes);
                rNodes.forEach(function(node){
                    node.parentNode.removeChild(node);
                });
            }
        };

        var script = document.createElement("script");
        script.type  = "text/javascript";
        script.async = true;

        script.src = "//" + apiHost +
            "/api/partner/v1/" + partnerid + "/widget" +
            "?type=" + type +
            "&target=" + target +
            "&block_count=" + block_count +
            "&callback=" + callback;

        script.src += "&url=" + encodeURIComponent(window.location.href);
        script.src += "&ref=" + encodeURIComponent(document.referrer);

        var entry = document.getElementsByTagName("script")[0];
        entry.parentNode.insertBefore(script, entry);
    }

    function escapeHtml(str) {
        if (! str.length) {
            return str;
        } else {
            return str
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    }

    function addCssLink(id, filename){
        var cssLink = document.getElementById(id);

        if (! cssLink) {
            cssLink       = document.createElement("link");
            cssLink.rel   = "stylesheet";
            cssLink.type  = "text/css";
            cssLink.media = "screen";
            cssLink.href  = filename;
            cssLink.id    = id;

            document.getElementsByTagName("head")[0].appendChild(cssLink);
        }
    }

    function renderWidgets() {
        var widgetDomElements = document.getElementsByTagName("a");
        for (var i = 0; i < widgetDomElements.length; i++) {
            if (widgetDomElements[i].className.indexOf("girus_serviceblock_widget") !== -1) {
                config = getServiceblockWidgetParams(widgetDomElements[i]);
                renderServiceblockWidget(widgetDomElements[i], config);
            }
        }
    }

    window.Girus = Girus;
    window.girusjssdk.prepare.forEach(function(args){
        Girus[args[0]](args[1]);
    });
    renderWidgets();

})(this);
