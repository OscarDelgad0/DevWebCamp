<main class="registro">
    <h2 class="registro__heading"><?php echo $titulo; ?></h2>
    <p class="registro__descripcion">Elige tu plan</p>

    
    <div class="paquetes__grid">

        <div class="paquete">
            <h3 class="paquete__nombre">Pasee gratis</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso virtual DevWebCamp</li>
            </ul>

            <p class="paquete__precio">$0</p>

            <form method="POST" action="/finalizar-registro/gratis">
                <input type="submit" value="inscripción gratis" class="paquetes__submit">
            </form>
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">Paquete precencial</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso precencial a DevWebCamp</li>
                <li class="paquete__elemento">Pase por dos dias</li>
                <li class="paquete__elemento">Acceso a talleres y conferencias</li>
                <li class="paquete__elemento">Acceso a las grabaciones</li>
                <li class="paquete__elemento">Camisa del evento</li>
                <li class="paquete__elemento">Comida y bebida</li>
            </ul>
            <p class="paquete__precio">$199</p>
            <div id="smart-button-container">
                <div style="text-align: center;">
                    <div id="paypal-button-container"></div>
                </div>
            </div>            
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">Paquete Virsual</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso precencial a DevWebCamp</li>
                <li class="paquete__elemento">Pase por dos dias</li>
                <li class="paquete__elemento">Acceso a talleres y conferencias</li>
                <li class="paquete__elemento">Acceso a las grabaciones</li>

            </ul>
            <p class="paquete__precio">$49</p>
            <div id="smart-button-container">
                <div style="text-align: center;">
                    <div id="paypal-button-container-virtual"></div>
                </div>
            </div> 
        </div>

        
    </div>

</main>

<script src="https://www.paypal.com/sdk/js?client-id=AdZYCBzKoavpvx_c8zX8A5KPMGcOkBobc1zaWuAXFMa98eRH74AhB1glSIbM4jutX8LuAWYevQzLB6FH&enable-funding=venmo&currency=USD" data-sdk-integration-source="button-factory"></script>
 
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
            purchase_units: [{"description":"Pase presencial","amount":{"currency_code":"USD","value":199}}]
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
            }).then( respuesta => respuesta.json())
            .then(resultado => {
                if(resultado.resultado){
                    actions.redirect('http://localhost:3000/finalizar-registro/conferencias');
                }
            })
            
          });
        },
 
        onError: function(err) {
          console.log(err);
        }
      }).render('#paypal-button-container');


      // Pase virtual
      
    paypal.Buttons({
      style: {
        shape: 'rect',
        color: 'blue',
        layout: 'vertical',
        label: 'pay',
      },

      createOrder: function(data, actions) {
        return actions.order.create({
          purchase_units: [{"description":"2","amount":{"currency_code":"USD","value":49}}]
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
          }).then( respuesta => respuesta.json())
          .then(resultado => {
              if(resultado.resultado){
                  actions.redirect('http://localhost:3000/finalizar-registro/conferencias');
              }
          })
          
        });
      },

      onError: function(err) {
        console.log(err);
      }
    }).render('#paypal-button-container-virtual');

    }
 
  initPayPalButton();
</script>