new Vue({
  el: '#delivery_vue',
  data: {
    delivery_method: null,
    courier: null,
    selected_city: null,
    city_name: null,
    selected_office: null,
    office: null,
  },
  computed: {
    delivery_by_courier: function () {
      return this.delivery_method == "office" || this.delivery_method == "address";
    }
  },
  watch: {
    delivery_method: function(newv, oldv) {
      this.destroyCitySelect()
      this.destroyCourier()
    },
    courier: function (newv, oldv) {
      this.destroyCitySelect();
      this.getSpeedyCities();
    },
    
    // For test
    selected_city: function(newv, oldv){
      console.log("OK" + newv);
      this.getOffice();
    }
  },
  methods: {
    destroyCourier: function(){
      if ($('select#courier').hasClass("form-select")){
        this.courier = null;
        $('select#courier').val(null).trigger('change');
      }
    },
    destroyCitySelect: function() {
      if ($('select#city').hasClass("form-select")) {
          this.selected_city = null
          this.city_name = null

          $('select#city').select2('destroy');
          $('select#city').val(null).trigger('change');
      }
  },
    getSpeedyStreet: function () {
      var app = this;

      this.$nextTick(() => {
        $('select#street').select2({
          allowClear: true,
          placeholder: 'Изберете град',
          // language: "bg",
          minimumInputLength: 2,
          ajax: {
            url: '/speedy/cities',
            type: "POST",
            delay: 250,
            processResults: function (response) {
              return {
                results: response.data
              };
            }
          }
        });

        $('select#city').on('select2:select', (e) => {
          app.selected_city = e.params.data.id;
          app.city_name = e.params.data.text;
        });

        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
      })
    },
    getSpeedyCities: function () {
      var app = this;

      this.$nextTick(() => {
        $('select#city').select2({
          allowClear: true,
          placeholder: 'Изберете град',
          // language: "bg",
          minimumInputLength: 2,
          ajax: {
            url: '/speedy/cities',
            type: "POST",
            delay: 250,
            processResults: function (response) {
              return {
                results: response.data
              };
            }
          }
        });

        $('select#city').on('select2:select', (e) => {
          app.selected_city = e.params.data.id;
          app.city_name = e.params.data.text;
        });

        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
      })
    },

    getOffice: function() {
      let app = this

      // this.destroyOfficeSelect()

      this.$nextTick(() => {
          $('select#office').select2({
              allowClear: true,
              placeholder: 'Избери офис',
              language: "bg",
              ajax: {
                url: '/speedy/offices',
                  type: "POST",
                  data: function(params) {
                      return {
                          q: params.term,
                          city: app.city_name
                      }
                  },
                  processResults: function (response) {
                      return {
                          results: response.data
                      };
                  },
                  delay: 500
              },
          });

          $('select#office').on('select2:select', function(e) {
              let data = e.params.data
              console.log(data);
              $('#office-text').val(data.text)
              app.selected_office = data.text
              // if (data.code) {
              //     app.office_code = data.code
              // }
          })
      })
  },



  }
});