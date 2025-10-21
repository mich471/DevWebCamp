<main class="registro">
  <h2 class="registro__heading"><?php echo $titulo; ?></h2>
  <p class="registro__descripcion">Elige tu plan</p>

  <div class="paquetes__grid">
    <div class="paquete">
      <h3 class="paquete__nombre">Pase gratis</h3>
      <ul class="paquete__lista">
        <li class="paquete__elemento">Acceso Virtual a DevWewbCamp</li>
      </ul>

      <p class="paquete__precio">$0</p>

      <form action="/finalizar-registro/gratis" method="POST">
        <input type="submit" class="paquetes__submit" value="Inscripcion Gratis">
      </form>
    </div>
    <div class="paquete">
      <h3 class="paquete__nombre">Pase presencial</h3>
      <ul class="paquete__lista">
        <li class="paquete__elemento">Acceso Presencial a DevWewbCamp</li>
        <li class="paquete__elemento">Pase por 2 Dias</li>
        <li class="paquete__elemento">Acceso a Talleres y Conferencias</li>
        <li class="paquete__elemento">Acceso a las Grabaciones</li>
        <li class="paquete__elemento">Camisa del Evento</li>
        <li class="paquete__elemento">Comida y bebida</li>
      </ul>

      <p class="paquete__precio">$199</p>
      <div id="paypal-container-WX4EJAVTMDFJG"></div>
    </div>
    <div class="paquete">
      <h3 class="paquete__nombre">Pase Virtual</h3>
      <ul class="paquete__lista">
        <li class="paquete__elemento">Acceso Virtual a DevWewbCamp</li>
        <li class="paquete__elemento">Pase por 2 Dias</li>
        <li class="paquete__elemento">Acceso a Talleres y Conferencias</li>
        <li class="paquete__elemento">Acceso a las Grabaciones</li>
      </ul>

      <p class="paquete__precio">$49</p>
      <div id="paypal-container-WX4EJAVTMDFJG-virtual"></div>

    </div>
  </div>
</main>
<script src="https://www.paypal.com/sdk/js?client-id=ARd9cTwh9Uy0Hh_XF_EXb17bQkNlVimu1vYUvqwsqCwgnqtcAiuZmQuI1nSK0shBRFsBnM-xRYDBKaKo&components=buttons&disable-funding=venmo&currency=USD">

</script>

<script>
  function initPayPalButton() {
    paypal.Buttons({
      style: {
        shape: 'rect',
        color: 'blue',
        layout: 'vertical',
        label: 'pay',
      },

      createOrder: function(data, actions) {
        return actions.order.create({
          purchase_units: [{
            "description": "1",
            "amount": {
              "currency_code": "USD",
              "value": 199
            }
          }]
        });
      },

      onApprove: function(data, actions) {
        return actions.order.capture().then(function(orderData) {
          const datos = new FormData();
          datos.append('paquete_id', orderData.purchase_units[0].description);
          datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

          fetch('/finalizar-registro/pagar', {
              method: 'POST',
              body: datos
            })
            .then(respuesta => respuesta.json())
            .then(resultado => {
              if (resultado.resultado) {
                actions.redirect('http://localhost:3000/finalizar-registro/conferencias')
              }
            })

        });
      },

      onError: function(err) {
        console.log(err);
      }
    }).render("#paypal-container-WX4EJAVTMDFJG");


    //PASE VIRTUAL      
    paypal.Buttons({
      style: {
        shape: 'rect',
        color: 'blue',
        layout: 'vertical',
        label: 'pay',
      },

      createOrder: function(data, actions) {
        return actions.order.create({
          purchase_units: [{
            "description": "2",
            "amount": {
              "currency_code": "USD",
              "value": 49
            }
          }]
        });
      },

      onApprove: function(data, actions) {
        return actions.order.capture().then(function(orderData) {

          const datos = new FormData();
          datos.append('paquete_id', orderData.purchase_units[0].description);
          datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

          fetch('/finalizar-registro/pagar', {
              method: 'POST',
              body: datos
            })
            .then(respuesta => respuesta.json())
            .then(resultado => {
              if (resultado.resultado) {
                actions.redirect('http://localhost:3000/finalizar-registro/conferencias');
              }
            })

        });
      },

      onError: function(err) {
        console.log(err);
      }
    }).render("#paypal-container-WX4EJAVTMDFJG-virtual");

  }

  initPayPalButton();
</script>