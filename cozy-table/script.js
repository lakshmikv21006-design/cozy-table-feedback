// jQuery enhances the controls. The browser posts the form directly to PHP.
$(function () {
  const form = document.getElementById('feedback');
  const nameField = form.elements.name;
  const visit = form.elements.visit;
  // The restaurant uses India local time on both client and server.
  visit.max = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'Asia/Kolkata', year: 'numeric', month: '2-digit', day: '2-digit'
  }).format(new Date());

  function validateName() {
    nameField.setCustomValidity(nameField.value.trim() ? '' : 'Please enter your name.');
  }
  $(nameField).on('input', validateName);
  $(form).on('submit', function (event) {
    validateName();
    if (!form.reportValidity()) event.preventDefault();
  });

  // Hover previews a score. Leaving the group restores the selected score.
  $('.stars').each(function () {
    const group = $(this);
    const labels = group.find('label');
    function paint(score) {
      labels.each(function (index) {
        $(this).toggleClass('on', index < score);
      });
    }
    function showSelection() {
      paint(Number(group.find(':checked').val()) || 0);
    }
    labels.on('mouseenter', function () { paint(Number($(this).find('input').val())); });
    group.on('mouseleave change', showSelection);
    $(window).on('pageshow', showSelection);
  });

  function updateCounter() {
    $('#count').text(form.elements.comments.value.length + ' / 500');
  }
  $(form.elements.comments).on('input', updateCounter);
  $(window).on('pageshow', updateCounter);
  $(form).on('reset', function () {
    // Reset values first, then refresh the decorations.
    setTimeout(function () {
      nameField.setCustomValidity('');
      $('.stars').trigger('change');
      updateCounter();
    }, 0);
  });
});
