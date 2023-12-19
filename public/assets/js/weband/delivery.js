
new Vue({
  el: '#delivery_vue',
  data: {
    delivery_method: null,
    courier: null,
    selected_city: null,
    city_name: null,
    selected_office: null,
    office: null,
    datatable: null,
    datatable2: null,
    order_number: null,
    order_items: null,
    total_price: null,
    final_price: null,
    items_quantity: null,
    item_search_input: null,
  },
  computed: {
    delivery_by_courier: function () {
      return this.delivery_method == "office" || this.delivery_method == "address";
    }
  },
  watch: {
    items_quantity: function (newv, oldv) {
      this.getOrderItems();
      this.getTotalPrice();
    },
    delivery_method: function (newv, oldv) {
      this.destroyCitySelect()
      this.destroyCourier()
    },
    courier: function (newv, oldv) {
      this.destroyCitySelect();
      this.getSpeedyCities();
    },

    selected_city: function (newv, oldv) {
      this.getOffice();
    }
  },
  methods: {

    calculateSpeedyOfficeDelivery: function calculateSpeedyOfficeDelivery(office) {

    },
    searchInput: function(){
      if ($("#search_input").val().length >= 3) {
        this.datatable2.draw();
    }
    },

    initDatatable2: function () {
      return $('#new_items').DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 25,
        "ajax": {
          "url": $('#new_items').data('route'),
          "type": "POST",
          "data": function (d) {
            d['name'] = $("#search_input").val();
            d['id'] = $('#new_items').data('id');
          },
        },
        "columns": [{
          "data": "item",
        },
        {
          "data": "availability",
        },
        {
          "data": "action",
        }
        ],
      });
    },

    initDatatable: function () {
      return $('#orders_table').DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 25,
        "ajax": {
          "url": $('#orders_table').data('route'),
          "type": "POST",
          "data": function (d) {
            d['id'] = $('#orders_table').data('id');
          },
        },
        "columns": [{
          "data": "image",
        },
        {
          "data": "item",
        },
        {
          "data": "code",
        },
        {
          "data": "qty",
        },
        {
          "data": "price",
        },
        {
          "data": "final_price",
        },
        {
          "data": "action",
          "width": "6%"
        }
        ],

      });
    },
    getTotalPrice: function () {
      let total = 0;
      for (let i = 0; i < this.items.length; i++) {
        total += this.items[i].price * this.items[i].quantity;
      }
      this.total_price = parseFloat(total).toFixed(2);
      this.items_quantity = this.items.length;
    },

    getOrderItems: function () {
      axios.get('items/' + this.order_number)
        .then(response => {
          this.items = response.data;
          this.$nextTick(() => {
            this.getTotalPrice();
          });
        })
        .catch(error => {
          console.error(error);
        });
    },
    searchInput: function () {
      if ($("#search_input").val().length >= 3) {
        this.datatable2.draw();
      }
    },

    addItem: function (event) {
      let app = this;
      const route = event.currentTarget.getAttribute('data-add-route');
      console.log(route);
      $.ajax({
        url: route,
        type: 'POST',
      })
        .done(function (data) {
          if (data.success) {
            app.datatable2.draw()
            app.datatable.draw()
            ++app.items_quantity;
          } else {
            Swal.fire("Опа", data.message, "error");
          }
        })
        .fail(function (err) {
          Swal.fire("Опа", "Възникна проблем", "error");
        })
        .always(function () {
          // console.log("complete");
        })

    },

    removeItem: function (event) {
      let app = this;
      const route = event.currentTarget.getAttribute('data-delete-route');
      $.ajax({
        url: route,
        type: 'DELETE',
      })
        .done(function (data) {
          if (data.success) {
            app.datatable2.draw()
            app.datatable.draw()
            --this.items_quantity;
          } else {
            Swal.fire("Опа", data.message, "error");
          }
        })
        .fail(function (err) {
          Swal.fire("Опа", "Възникна проблем", "error");
        })
        .always(function () {
          // console.log("complete");
        })

    },


    destroyCourier: function () {
      if ($('select#courier').hasClass("form-select")) {
        this.courier = null;
        $('select#courier').val(null).trigger('change');
      }
    },
    destroyCitySelect: function () {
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

    getOffice: function () {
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
            data: function (params) {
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

        $('select#office').on('select2:select', function (e) {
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

    handleDynamicButtonClick(event) {
      if (event.target.classList.contains('remove_item')) {
        this.removeItem(event);
      }
      else if (event.target.classList.contains('add_item')) {
        this.addItem(event);
      }
    },
  },

  mounted: function () {
    this.order_number = $('#order_number').val();
    this.order_items = this.getOrderItems();
    this.datatable2 = this.initDatatable2();
    this.datatable = this.initDatatable();
    $(document).on('click', '.remove_item', this.removeItem);
    $(document).on('click', '.add_item', this.addItem);
    //document.addEventListener('click', this.handleDynamicButtonClick);

  },
});