(function ($) {
  'use strict';

  function reindexRows() {
    $('#jokar-documents-table tbody tr.jokar-doc-row').each(function (index) {
      $(this)
        .find('[name^="jokar_documents["]')
        .each(function () {
          var name = $(this).attr('name');
          if (!name) {
            return;
          }
          $(this).attr(
            'name',
            name.replace(/jokar_documents\[\d+\]/, 'jokar_documents[' + index + ']')
          );
        });
    });
  }

  function bindRow($row) {
    $row.find('.jokar-doc-pick').on('click', function (e) {
      e.preventDefault();
      var $input = $row.find('.jokar-doc-file-id');
      var $label = $row.find('.jokar-doc-file-name');
      var frame = wp.media({
        title: 'انتخاب فایل',
        button: { text: 'استفاده از این فایل' },
        multiple: false,
      });
      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        $input.val(attachment.id);
        $label.text(attachment.filename || attachment.title || 'فایل انتخاب شد');
      });
      frame.open();
    });

    $row.find('.jokar-doc-clear').on('click', function (e) {
      e.preventDefault();
      $row.find('.jokar-doc-file-id').val('0');
      $row.find('.jokar-doc-file-name').text('فایلی انتخاب نشده');
    });

    $row.find('.jokar-doc-remove').on('click', function (e) {
      e.preventDefault();
      $row.remove();
      reindexRows();
    });
  }

  $(function () {
    $('#jokar-documents-table tbody tr.jokar-doc-row').each(function () {
      bindRow($(this));
    });

    $('#jokar-doc-add').on('click', function (e) {
      e.preventDefault();
      var index = $('#jokar-documents-table tbody tr').length;
      var tpl = $('#jokar-doc-row-template').html().replace(/\{\{index\}\}/g, String(index));
      var $row = $(tpl);
      $('#jokar-documents-table tbody').append($row);
      bindRow($row);
      reindexRows();
    });
  });
})(jQuery);
