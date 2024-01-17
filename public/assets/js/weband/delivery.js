
new Vue({
  el: '#delivery_vue',
  data: {
    delivery_method: null,
    courier: null,
    selected_city: null,
    city_name: null,
    post_code: null,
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
    free_delivery: false,
    street: null,
    calculateErrorMessage: null,
    hasItemType: false,
  },
  computed: {
    delivery_by_courier: function () {
      return this.delivery_method == "office" || this.delivery_method == "address";
    },
  },
  watch: {
    showNewItemsList: function (newv, oldv) {
      if (newv) {
        this.datatable2 = this.initDatatable2();
      }
    },
    items_quantity: function (newv, oldv) {
      this.getOrderItems();
      this.getTotalWeight();
      this.getTotalPrice();
      if (this.courier == "speedy") {
        this.calculateSpeedyDelivery();
      }
      else if (this.courier == "econt") {
        this.calculateEcontDelivery();
      }
    },
    delivery_method: function (newv, oldv) {
      this.destroyCitySelect();
      if (this.courier) {
        this.getCourierCities();
      }
      this.street = null;
      this.destroyOffice();
    },
    delivery_price: function (newv, oldv) {
      this.final_price = parseFloat(this.total_price);
      if (!this.free_delivery) {
        this.final_price += parseFloat(this.delivery_price);
      }
    },
    total_price: function (newv, oldv) {
      this.final_price = parseFloat(this.total_price).toFixed(2);
      if (!this.free_delivery) {
        this.final_price += parseFloat(this.delivery_price);
      }
    },
    final_price: function (newv, oldv) {
      this.final_price = parseFloat(this.final_price).toFixed(2);
    },

    courier: function (newv, oldv) {
      var app = this;
      this.destroyCitySelect();
      this.destroyOffice();
      this.$nextTick(() => {
        // this.getCourierCities();
        if (app.delivery_method == 'office') {
          app.getOffice();
        } else if (app.delivery_method == 'address') {
          console.log('Get Officess');
          app.getCourierCities();
        }
      })
    },
    payment: function (newv, oldv) {
      if (this.courier == "speedy") {
        this.calculateSpeedyDelivery();
      }
      else if (this.courier == "econt") {
        this.calculateEcontDelivery();
      }
    },

    selected_city: function (newv, oldv) {
      this.destroyOffice();
      //this.destroyStreet
      if (this.delivery_method == 'office') {
        this.getOffice();
      }
    },
    office: function office(newv, oldv) {
      if (newv != null && newv != '') {
        if (this.courier == 'econt') {
          this.calculateEcontDelivery();
        } else if (this.courier == 'speedy') {
          this.calculateSpeedyDelivery();
        }
      }
    },
    street: function street(newv, oldv) {
      if (newv != null && newv != '') {
        if (this.courier == 'econt') {
          this.calculateEcontDelivery();
        } else if (this.courier == 'speedy') {
          this.calculateSpeedyDelivery();
        }
      }
    },
    free_delivery: function free_delivery(newv, oldv) {
      if (this.free_delivery) {
        this.final_price = parseFloat(this.total_price).toFixed(2);
      } else {
        this.final_price = parseFloat(this.final_price) + parseFloat(this.delivery_price);
      }
      if (this.courier == "speedy") {
        this.calculateSpeedyDelivery();
      }
      else {
        this.calculateEcontDelivery();
      }
    },
    selected_office: function selected_office(newv, oldv){
      $('#office_name').val(this.selected_office);
    }
  },
  methods: {
    showItems: function () {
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
      const url = $('#user_submit_route').val();
      const names = $('#names').val();
      const email = $('#email').val();
      const phone = $('#phone').val();
      $.ajax({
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
          Swal.fire("Опа", "Възникна грешка!", "error");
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
          Swal.fire("Опа", "Възникна грешка!", "error");
          event.currentTarget.value = qty;
        })
        .always(function () {
          // console.log("complete");
        })
    },

    calculateEcontDelivery: function (office) {
      if (this.office || this.street) {
        var app = this;
        let amount = 0;
        if (this.payment == 1) {
          amount = this.total_price;
        }
        this.$nextTick(() => {
          axios.post('/econt/delivery', {
            city_id: app.selected_city,
            weight: app.total_weight,
            office: app.office,
            amount: amount,
            office_code: app.office_code,
            delivery_method: this.delivery_method,
            free_delivery: app.free_delivery,
            post_code: app.post_code
          }).then(function (response) {
            if (response.data.success) {
              app.delivery_price = parseFloat(response.data.price);
              app.calculateErrorMessage = null;
            } else {
              app.calculateErrorMessage = response.data.message;
              app.delivery_price = 0;
            }
          })["catch"](function (err) {
            console.log(err);
          });
        });
      }
    },

    calculateSpeedyDelivery: function (office) {
      if (this.office || this.street) {
        var app = this;
        let amount = 0;
        if (this.payment == 1) {
          amount = this.total_price;
        }
        this.$nextTick(() => {
          axios.post('/speedy/delivery', {
            city_id: app.selected_city,
            weight: app.total_weight,
            office: app.office,
            amount: amount,
            delivery_method: this.delivery_method,
            free_delivery: app.free_delivery,
            post_code: app.post_code

          }).then(function (response) {
            if (response.data.success) {
              app.delivery_price = parseFloat(response.data.price);
              app.calculateErrorMessage = null;
            } else {
              app.calculateErrorMessage = response.data.message;
              app.delivery_price = 0;
            }
          })["catch"](function (err) {
            console.log(err);
          });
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
      this.$nextTick(() => {
        let total = 0;
        for (let i = 0; i < this.items_quantity; i++) {
          total += this.items[i].weight * this.items[i].quantity;
        }
        this.total_weight = parseFloat(total).toFixed(2);
      });
    },

    getOrderItems: function () {
      const route = $('#order_items_route').val()
      let app = this;
      axios.get(route)
        .then(response => {
          app.items = response.data;
          app.$nextTick(() => {
            app.getTotalPrice();
          });
        })
        .catch(error => {
          console.error(error);
        });
    },

    addItem: function (event) {
      this.$nextTick(() => {
        if (event.target.closest('[data-bs-toggle]')) {
          console.log("Елементът или неговият родител имат атрибут data-bs-toggle");
          $('#add_item_modal').modal('show');
          this.ha
        } else {
          let app = this;
          const route = event.currentTarget.getAttribute('data-add-route');
          $.ajax({
            url: route,
            type: 'POST',
          })
            .done(function (data) {
              if (data.success) {
                app.datatable2.draw()
                app.datatable.draw()
                ++app.items_quantity;
                app.getTotalWeight();
              } else {
                Swal.fire("Опа", data.message, "error");
              }
            })
            .fail(function (err) {
              Swal.fire("Опа", "Възникна грешка!", "error");
            })
            .always(function () {
              // console.log("complete");
            })
        }
      });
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
          Swal.fire("Опа", "Възникна грешка!", "error");
        })
        .always(function () {
          // console.log("complete");
        })

    },
    // destroyStreet: function () {
    //   if ($('select#street').hasClass("form-select")) {
    //     this.street = null;
    //     $('select#street').select2('destroy');
    //     $('select#street').val(null).trigger('change');
    //   }
    // },
    destroyOffice: function () {
      if ($('select#office').data('select2')) {
        this.office = null;
        this.selected_office = null;
        this.office_code = null;
        this.post_code = null;
        $('select#office').select2('destroy');
        $('select#office').val(null).trigger('change');
      }
    },
    destroyCourier: function () {
      if ($('select#courier').data('select2')) {
        this.courier = null;
        $('select#courier').select2('destroy');
        $('select#courier').val(null).trigger('change');
        this.destroyCitySelect();
        // this.destroyStreet();
      }
    },
    destroyCitySelect: function () {
      var curr = this;
      this.$nextTick(() => {
        if ($('select#city').data('select2')) {
          curr.selected_city = null
          curr.city_name = null
          $('#controller_city_id').val(null);
          $('select#city').select2('destroy');
          // this.destroyOffice();
          curr.street = null;
        }
      })
    },
    // getStreet: function () {
    //   var app = this;
    //   let url = null;
    //   if (this.courier == 'speedy') {
    //     url = $('select#street').data('ajax-speedy')
    //   } else {
    //     url = $('select#street').data('ajax-econt')
    //   }

    //   console.log(url)
    //   $('select#street').select2({
    //     ajax: {
    //       url: url,
    //       type: "POST",
    //       delay: 250,
    //       data: function (params) {
    //         return {
    //           name: params.term,
    //           siteId: app.selected_city
    //         }
    //       },
    //       processResults: function (response) {
    //         return {
    //           results: response.data,
    //         };
    //       }
    //     },
    //     templateResult: function (data) {
    //       // Използваме text свойството като текст в списъка
    //       return data.text;
    //     },
    //     templateSelection: function (data, container) {
    //       // Използваме text свойството като избран текст
    //       return data.text;
    //     },
    //   })
    //   $('select#street').on('select2:select', function (e) {
    //     const text = e.params.data.text
    //     console.log(text);
    //     app.street = text;
    //     //getDeliveryPrice();
    //   });
    // },
    getCourierCities: function () {
      if ($('#controller_city_id').val()) {
        this.selected_city = parseInt($('#controller_city_id').val());
      }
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
          app.post_code = e.params.data.post_code;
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
          $('#office-text').val(data.text)
          app.selected_office = data.text
          app.office = data.id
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

    initData() {
      this.payment = $('#controller_payment_method').val();
      this.delivery_method = $('#controller_delivery_method').val();
      if ($('#controller_free_delivery').val() == '0') {
        this.free_delivery = 0;
      }
      let app = this
      this.$nextTick(() => {
        if (app.delivery_method == 'office' || app.delivery_method == 'address') {
          app.courier = $('#controller_courier').val();
          app.selected_city = parseInt($('#controller_city_id').val());
          app.city_name = $('#controller_city_name').val();
          this.post_code = $('#controller_post_code').val();
          app.street = $('#controller_address').val();
          if (app.delivery_method == 'office') {
            app.office = parseInt($('#controller_office_id').val());
          } else {
            console.log(app.street);
          }
        }
      })
    }
  },

  mounted: function () {
    this.order_number = $('#order_number').val();
    this.order_items = this.getOrderItems();
    this.datatable = this.initDatatable();
    $(document).on('click', '.remove_item', this.removeItem);
    $(document).on('click', '.add_item', this.addItem);
    $(document).on('change', '.input_quantity', this.updateItemQuantity);
    this.initData();

  },
});
