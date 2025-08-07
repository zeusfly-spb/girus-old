<div class="my-widget">
<?php
$this->headLink()->appendStylesheet('/css/pick-a-color-1.2.3.min.css');
$this->headScript()->appendFile('/js/tinycolor-0.9.15.min.js', 'text/javascript');
$this->headScript()->appendFile('/js/pick-a-color-1.2.3.min.js', 'text/javascript');
L('my');
echo $this->myMenu($this->userType, $this->selectMenu);
echo $this->form;
?>
<div class="widget-preview">
    <label for="preview" class="control-label"><?= L('my-widget-preview') ?></label>
    <div name="preview" id="preview"></div>
</div>
<div class="form-group">
    <label for="jscode" class="control-label"><?= L('my-widget-jscode') ?></label>
    <textarea rows="12" class="form-control" name="jscode" id="jscode"></textarea>
</div>
<div class="form-group">
    <label for="divcode" class="control-label"><?= L('my-widget-divcode') ?></label>
    <textarea rows="16" class="form-control" name="divcode" id="divcode"></textarea>
</div>
<script><?php $this->jsStart(); ?>
$(function(){
    $(".pick-a-color").pickAColor();
    var form = $("#form-widget");
    form.on("submit", function(){
        var div = "" +
            "    <div style=\"font-size: 0;\">\n" +
            "        <a class=\"girus_serviceblock_widget\"\n" +
            "           href=\"#\"\n" +
            "           data-partnerid=\"" + form.find("#partnerid").val() + "\"\n" +
            "           data-type=\"" + form.find("#type").val() + "\"\n" +
            "           data-target=\"" + form.find("#target").val() + "\"\n" +
            "           data-block_count=\"" + form.find("#block_count").val() + "\"\n" +
            "           data-img_width=\"" + form.find("#img_width").val() + "\"\n" +
            "           data-info_width=\"" + form.find("#info_width").val() + "\"\n" +
            "           data-header_color=\"#" + form.find("#header_color input").val() + "\"\n" +
            "           data-link_color=\"#" + form.find("#link_color input").val() + "\"\n" +
            "           data-button_color=\"#" + form.find("#button_color input").val() + "\"\n" +
            "           data-button_text_color=\"#" + form.find("#button_text_color input").val() + "\"\n" +
            "           data-layout=\"" + form.find("#layout").val() + "\"\n" +
            "        ></a>\n" +
            "    </div>\n";
        var js = "" +
        "<script type=\'text\/javascript\'>\n" +
        <?php if ($this->isTest()): ?>
        "    window.Girus = {\n" +
        "        scriptUrl: '<?= $this->config()->host; ?>',\n" +
        "        apiUrl:    '<?= $this->config()->host; ?>',\n" +
        "    };\n" +
        <?php endif; ?>
        "    (function(w, d, s, id) {\n"+
        "        w[id] = w[id] || function () {(w[id].prepare = w[id].prepare || []).push(arguments)};\n"+
        "        var js, fjs = d.getElementsByTagName(s)[0];\n"+
        "        if (d.getElementById(id)) {return;}\n"+
        "        js = d.createElement(s); js.type = \'text\/javascript\'; js.async = true;\n"+
        "        js.src = \'\/\/<?= $this->config()->host; ?>\/embed\/js\/lib.js?1\';\n"+
        "        fjs.parentNode.insertBefore(js, fjs);\n"+
        "    })(window, document, \'script\', \'girusjssdk\');\n"+
        "    girusjssdk(\'init\', {no_service_stub: {}});\n" +
        "<\/script>";
        $("#jscode").val(js);
        $("#divcode").val(div);
        $("#preview").empty();
        $("#preview").append($(div));
        $("#preview").append($(js));
        return false;
    });
})
<?php $this->jsEnd(); ?></script>
</div>