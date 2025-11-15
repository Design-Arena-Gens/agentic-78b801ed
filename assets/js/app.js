$(function(){
  $(document).on('submit', 'form[data-ajax="true"]', function(e){
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('[type="submit"]');
    $btn.prop('disabled', true);
    $.ajax({
      url: $form.attr('action'),
      method: $form.attr('method') || 'POST',
      data: new FormData(this),
      processData: false,
      contentType: false,
      dataType: 'json'
    }).done(function(resp){
      if (resp.success) {
        if (resp.redirect) { window.location = resp.redirect; return; }
        if (resp.message) {
          alert(resp.message);
        }
        if ($form.data('reset') === true) {
          $form[0].reset();
        }
        $(document).trigger('ajax:success', resp);
      } else {
        alert(resp.error || 'Operation failed');
      }
    }).fail(function(){
      alert('Request failed');
    }).always(function(){
      $btn.prop('disabled', false);
    });
  });
});
