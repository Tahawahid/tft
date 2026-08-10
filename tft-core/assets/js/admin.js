(function ($) {
  'use strict';

  function bindImageFields(context) {
    $(context)
      .find('.tft-image-field')
      .each(function () {
        var $wrap = $(this);
        if ($wrap.data('tftBound')) {
          return;
        }
        $wrap.data('tftBound', true);

        var $input = $wrap.find('input[type="hidden"]');
        var $preview = $wrap.find('.tft-image-preview');

        $wrap.on('click', '.tft-image-select', function (e) {
          e.preventDefault();
          var frame = wp.media({
            title: 'Select image',
            button: { text: 'Use image' },
            multiple: false,
          });
          frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.id);
            var url =
              (attachment.sizes && attachment.sizes.medium && attachment.sizes.medium.url) ||
              attachment.url;
            $preview.html('<img src="' + url + '" alt="" style="max-width:220px;height:auto;" />');
          });
          frame.open();
        });

        $wrap.on('click', '.tft-image-clear', function (e) {
          e.preventDefault();
          $input.val('');
          $preview.empty();
        });
      });
  }

  $(function () {
    bindImageFields(document);
  });
})(jQuery);
