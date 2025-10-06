// site url
var siteUrl = document.getElementById("siteUrl").value;
// allow Vue to use Vuelidate and Validators

if (document.getElementById("transaction_report")) {
  var app = new Vue({
    el: "#transaction_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
        user: "",
        payment: "",
      },
      payments: ["POS", "TRANSFER", "CASH"],
      users: [],
      transactions: [],
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
      message: "",
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
        user: {},
        payment: {
          required,
        },
      },
    },
    mounted() {
      this.getUser();
    },
    methods: {
      getTransactionReport() {
        this.transactions = "";
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getTransactionReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                if (this.transactionReport.user != "") {
                  this.message =
                    " Transaction Reports for " +
                    this.transactionReport.user +
                    " on " +
                    this.date;
                } else {
                  this.message = " Transaction Reports on " + this.date;
                }
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                "-" +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getUser() {
        axios
          .get(siteUrl + "AjaxRequest/getcashier")
          .then((response) => {
            console.log(response.data);
            this.users = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Csv/transactionToCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate +
            "/" +
            this.transactionReport.user +
            "/" +
            this.transactionReport.payment;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("store_report")) {
  var app = new Vue({
    el: "#store_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      totalUpdated: 0,
      totalPrice: 0,
      transactions: "",
      exportStoreState: true,
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    computed: {
      // years() {
      // 	const years = new Date().getFullYear()
      // 	return Array.from(
      // 		{ length: years - 2010 },
      // 		(value, index) => 2011 + index
      // 	)
      // },
      // months() {
      // 		new Date().getMonth();
      // 	return Array.from({ length: months - 2010 }, (value, index) => 2011 + index)
      // }
    },
    methods: {
      getStoreReport() {
        this.transactions = "";
        this.error = false;
        // this.buttonState = true
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getStoreReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.getStoreValue();
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportStoreState = false;
                // this.totalUpdated = response.data.value
                // this.totalPrice =
                // response.data.totalPrice * response.data.result[0].cost_price
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getStoreValue() {
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getStoreValue", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              this.totalUpdated = response.data.value;
              this.totalPrice =
                response.data.totalPrice * response.data.result[0].cost_price;
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Admin/exportStoreCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("receipt")) {
  var app = new Vue({
    el: "#receipt",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      transactions: "",
      exportStoreState: true,
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    methods: {
      getPrintedReceipt() {
        this.transactions = "";
        this.error = false;
        // this.buttonState = true
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getPrintedReceipt", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportStoreState = false;
                // this.totalUpdated = response.data.value
                // this.totalPrice =
                // response.data.totalPrice * response.data.result[0].cost_price
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      printReceipt(code) {
        window.location = siteUrl + "print_receipt/" + code;
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("shelf_report")) {
  var app = new Vue({
    el: "#shelf_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      totalUpdated: 0,
      totalPrice: 0,
      exportShelfState: true,
      transactions: [],
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    methods: {
      getShelfReport() {
        this.transactions = "";
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getShelfReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.getShelfValue();
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportShelfState = false;
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getShelfValue() {
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getShelfValue", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              this.totalUpdated = response.data.value;
              this.totalPrice =
                response.data.totalPrice * response.data.result[0].cost_price;
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Admin/exportShelfCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("transfer_report")) {
  var app = new Vue({
    el: "#transfer_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      totalUpdated: 0,
      exportShelfState: true,
      transactions: [],
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    methods: {
      getShelfReport() {
        this.transactions = "";
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getTransferReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data.result;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportShelfState = false;
                this.totalUpdated = response.data.value;
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Csv/transferToCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("new_report")) {
  var app = new Vue({
    el: "#new_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      totalUpdated: 0,
      exportShelfState: true,
      transactions: [],
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    methods: {
      getNewItemReport() {
        this.transactions = "";
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getNewItemReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data.result;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportShelfState = false;
                this.totalUpdated = response.data.value;
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Csv/newItemToCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("adjust_report")) {
  var app = new Vue({
    el: "#adjust_report",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
      },
      totalUpdated: 0,
      exportShelfState: true,
      transactions: [],
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
      },
    },
    methods: {
      getAdjustmentReport() {
        this.transactions = "";
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getAdjustmentReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.isLoading = false;
                this.buttonState = false;
                this.transactions = response.data.result;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
                this.exportShelfState = false;
                this.totalUpdated = response.data.value;
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Csv/adjustmentToCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate;
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}

if (document.getElementById("stock_level_report")) {
  var app = new Vue({
    el: "#stock_level_report",
    data: {
      exportShelfState: false,
      transactions: "",
      date: "",
      error: false,
    },
    mounted() {
      this.getStockLevelReport();
    },
    methods: {
      getStockLevelReport() {
        axios
          .post(siteUrl + "AjaxRequest/getStockLevelReport")
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              this.transactions = response.data;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href = siteUrl + "Csv/stockLevelToCsv";
        }, 1000);
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}
if (document.getElementById("item_sales")) {
  var app = new Vue({
    el: "#item_sales",
    data: {
      transactionReport: {
        startDate: "",
        endDate: "",
        item: "",
        user: "",
      },
      transactions: [],
      exportShelfState: true,
      users: [],
      items: [],
      result: {
        totalQuantity: "",
        totalPrice: "",
        name: "",
        subcategory: "",
      },
      resultSet: false,
      buttonState: false,
      isLoading: false,
      date: "",
      error: false,
    },

    validations: {
      transactionReport: {
        startDate: {
          required,
        },
        endDate: {
          required,
        },
        item: {
          required,
        },
        user: {},
      },
    },
    mounted() {
      // fetch items
      this.getItems();
      // fetch users
      this.getUser();
    },

    methods: {
      getSalesReport() {
        this.resultSet = false;
        this.error = false;
        this.buttonState = true;
        this.isLoading = true;
        //it will validate all fields
        this.$v.transactionReport.$touch();
        if (this.$v.transactionReport.$invalid) {
          this.buttonState = false;
          this.isLoading = false;
          return;
        }
        let logForm = this.toFormData(this.transactionReport);
        axios
          .post(siteUrl + "AjaxRequest/getSalesReport", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data != 2) {
              setTimeout(() => {
                this.resultSet = true;
                this.isLoading = false;
                this.buttonState = false;
                this.result.totalQuantity = response.data.totalQuantity;
                this.result.totalPrice = response.data.totalPrice;
                this.result.name = response.data.item[0].product_name;
                this.result.subcategory =
                  response.data.item[0].product_sub_category;
                this.date =
                  this.transactionReport.startDate +
                  " to " +
                  this.transactionReport.endDate;
              }, 2000);
            } else {
              this.isLoading = false;
              this.buttonState = false;
              this.error = true;
              this.date =
                this.transactionReport.startDate +
                " to " +
                this.transactionReport.endDate;
            }
          })
          .catch((error) => {
            console.log(error);
          });
        console.log(this.transactionReport);
      },
      getItems() {
        axios
          .get(siteUrl + "AjaxRequest/getItems")
          .then((response) => {
            console.log(response.data);
            this.items = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      exportToCsv() {
        setTimeout(() => {
          window.location.href =
            siteUrl +
            "Csv/itemSalesToCsv/" +
            this.transactionReport.startDate +
            "/" +
            this.transactionReport.endDate +
            "/" +
            this.transactionReport.item +
            "/" +
            this.transactionReport.user;
        }, 1000);
      },
      getUser() {
        axios
          .get(siteUrl + "AjaxRequest/getcashier")
          .then((response) => {
            console.log(response.data);
            this.users = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      toFormData(object) {
        var fm = new FormData();
        for (var key in object) {
          if (object.hasOwnProperty(key)) {
            fm.append(key, object[key]);
          }
        }
        return fm;
      },
    },
  });
}
