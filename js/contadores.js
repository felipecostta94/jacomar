$(document).ready(function(){
  //Contadores dinâmicos
  $(window).scroll(function(){
    if($('.count').length > 0){
      if(checkVisible(document.getElementById('counter'))){
          $('.count:not(.started)').each(function () {
              $(this).addClass('started');
              $(this).prop('Counter',0).animate({
                  Counter: $(this).text()
              }, {
                  duration: 4000,
                  easing: 'swing',
                  step: function (now) {
                      $(this).text(Math.ceil(this.Counter).toLocaleString());
                  }
              });
          });
        }
      }
  });

});


  