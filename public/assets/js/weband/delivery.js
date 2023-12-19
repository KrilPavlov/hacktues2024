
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
    total_weight: null,
    items_quantity: null,
    item_search_input: null,
    office_code: null,
    payment: null,
    delivery_price: 0,
    final_price: 0,
    showNewItemsList: false,
  },
  computed: {
    delivery_by_courier: function () {
      return this.delivery_method == "office" || this.delivery_method == "address";
    },
  },
  watch: {
    showNewItemsList: function(newv, oldv) {
      if(newv){
        this.datatable2 = this.initDatatable2();
      }
    },
    items_quantity: function (newv, oldv) {
      this.getOrderItems();
      this.getTotalPrice();
      this.getTotalWeight();
      if (this.courier == "speedy") {
        this.calculateSpeedyOfficeDelivery();
      }
      else if (this.courier == "econt") {
        this.calculateEcontOfficeDelivery();
      }
    },
    delivery_method: function (newv, oldv) {
      this.destroyCitySelect()
      this.destroyCourier()
    },
    delivery_price: function (newv, oldv) {
      this.final_price = parseFloat(this.total_price) + parseFloat(this.delivery_price);
    },
    total_price: function (newv, oldv) {
      this.final_price = parseFloat(this.total_price + this.delivery_price).toFixed(2);
    },
    final_price: function (newv, oldv) {
      this.final_price = parseFloat(this.final_price).toFixed(2);
    },
    courier: function (newv, oldv) {
      this.destroyCitySelect();
      this.getCourierCities();
    },
    payment: function (newv, oldv) {
      if (this.courier == "speedy") {
        this.calculateSpeedyOfficeDelivery();
      }
      else if (this.courier == "econt") {
        this.calculateEcontOfficeDelivery();
      }
    },

    selected_city: function (newv, oldv) {
      this.getOffice();
    },
    office: function office(newv, oldv) {
      if (newv != null && newv != '') {
        if (this.courier == 'econt') {
          this.calculateEcontOfficeDelivery();
        } else if (this.courier == 'speedy') {
          this.calculateSpeedyOfficeDelivery();
        }
      }
    },
  },
  methods: {
    showItems: function() {
      this.showNewItemsList = true;
      
    },
    showUserModal: function () {
      $('#user_modal').modal('show');
    },
    closeUserModal: function () {
      $('#user_modal').modal('hide')
    },
    submitUserModal: function () {
      let app = this;
      const url = $('#user_edit_route').val();
      const names = $('#names').val();
      const email = $('#email').val();
      const phone = $('#phone').val();
      $.ajax({
        _token: '{{ csrf_token() }}',
        url: url,
        type: 'POST',
        data: {
          names: names,
          email: email,
          phone: phone,
          order_number: app.order_number,
        }
      })
        .done(function (data) {
          if (data.success) {
            location.reload();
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
    updateItemQuantity: function (event) {
      let app = this;
      const route = event.currentTarget.getAttribute('data-route');
      const qty = event.currentTarget.value;
      const itemId = event.currentTarget.dataset.itemId;
      console.log(qty);
      $.ajax({
        url: route,
        type: 'POST',
        data: { qty: qty, item_id: itemId }
      })
        .done(function (data) {
          if (data.success) {
            app.datatable.draw()
            ++app.items_quantity;
          } else {
            Swal.fire("Опа", data.message, "error");
          }
        })
        .fail(function (err) {
          Swal.fire("Опа", "Възникна проблем", "error");
          event.currentTarget.value = qty;
        })
        .always(function () {
          // console.log("complete");
        })
    },

    calculateEcontOfficeDelivery: function calculateEcontOfficeDelivery(office) {
      if (this.office) {
        var app = this;
        axios.post('/econt/delivery', {
          city_id: app.selected_city,
          weight: app.total_weight,
          office: app.office,
          office_code: app.office_code,
          delivery_method: 'office'
        }).then(function (response) {
          if (response.data.success) {
            console.log(response.data.price);
            app.delivery_price = parseFloat(response.data.price);
          } else {
            console.log(response.data.message);
            alert("Грешка при пресмятане на доставката.");
          }
        })["catch"](function (err) {
          console.log(err);
        });
      }
    },

    calculateSpeedyOfficeDelivery: function (office) {
      if (this.office) {
        var app = this;
        let amount = 0;
        if (this.payment == 1) {
          amount = this.total_price;
        }
        axios.post('/speedy/delivery', {
          weight: app.total_weight,
          office: app.office,
          amount: amount,
          delivery_method: 'office'
        }).then(function (response) {
          if (response.data.success) {
            app.delivery_price = parseFloat(response.data.price);
          } else {
            alert("Грешка при пресмятане на доставката.");
          }
        })["catch"](function (err) {
          console.log(err);
        });
      }
    },
    searchInput: function () {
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
          "width": "10%"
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

    getTotalWeight: function () {
      let total = 0;
      for (let i = 0; i < this.items_quantity; i++) {
        total += this.items[i].weight * this.items[i].quantity;
      }
      this.total_weight = parseFloat(total).toFixed(2);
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
            app.datatable.draw()
            --app.items_quantity;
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
    getCourierCities: function () {
      let url = null;
      if (this.courier == 'speedy') {
        url = '/speedy/cities';
      }
      else if (this.courier == 'econt') {
        url = '/econt/cities';
      }
      var app = this;
      this.$nextTick(() => {
        $('select#city').select2({
          allowClear: true,
          placeholder: 'Изберете град',
          // language: "bg",
          minimumInputLength: 2,
          ajax: {
            url: url,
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
      let app = this;
      let url = null;
      if (this.courier == "speedy") {
        url = '/speedy/offices';
      }
      else if (this.courier == "econt") {
        url = '/econt/offices';
      }
      this.$nextTick(() => {
        $('select#office').select2({
          allowClear: true,
          placeholder: 'Избери офис',
          language: "bg",
          ajax: {
            url: url,
            type: "POST",
            data: function (params) {
              return {
                q: params.term,
                city: app.city_name,
                city_id: app.selected_city,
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
          app.office = data.id;
          if (data.code) {
            app.office_code = data.code;
          }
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
    this.datatable = this.initDatatable();
    $(document).on('click', '.remove_item', this.removeItem);
    $(document).on('click', '.add_item', this.addItem);
    $(document).on('change', '.input_quantity', this.updateItemQuantity);

    //document.addEventListener('click', this.handleDynamicButtonClick);

  },
});