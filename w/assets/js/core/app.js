// site url
var siteUrl = document.getElementById("siteUrl").value;
// allow Vue to use Vuelidate and Validators
Vue.use(window.vuelidate.default);
const { required, email, minLength, sameAs } = window.validators;

// amount filter
Vue.filter("currency", function (value) {
  var formatter = new Intl.NumberFormat("en-NG", {
    style: "currency",
    currency: "NGN",
    minimumFractionDigits: 2,
  });
  return formatter.format(value);
  //return "₦" + parseFloat(value).toFixed(2)
});

// check if ID exist
if (document.getElementById("home")) {
  // instantiate vue
  var vm = new Vue({
    el: "#home",
    data: {
      categories: [],
      products: [],
      searchMessage: "",
      clickItems: [],
      isLoading: false,
      errorMessage: false,
      checkListItem: [],
      totalPrice: 0,
      paymentMode: [
        "POS",
        "TRANSFER",
        "CASH",
        "POS/TRANSFER",
        "CASH/POS",
        "CASH/TRANSFER",
      ],
      paymentMethod: null,
      isCash: false,
      isPos: false,
      isTransfer: false,
      isPosTransfer: false,
      isPosCash: false,
      isCashTransfer: false,
      orderValidate: true,
      cash: "",
      posAmount: "",
      transferAmount: "",
      posCash: "",
      cashValidate: "",
      totalSales: 0,
      transactionSuccessful: false,
      transactionLoading: false,
      searchData: "",
      addButtonState: false,
      customerOnHold: [],
      trackingCode: "",
      getResultFromCode: false,
      countOnHold: 0,
      existingTrackCode: "",
    },
    mounted() {
      // get all category
      this.getProductCategory();
      // fetch all producst
      this.getProducts();
      // fetch transaction
      this.fetchCheckList();
      // get totalPrice
      this.getTotalPrice();
      // get totalSales
      this.getTotalSales();
      // fetch customerOn Hold
      this.fetchOnHold();
    },
    watch: {
      paymentMethod: function () {
        if (this.paymentMethod == null || this.paymentMethod == "") {
          this.orderValidate = true;
        } else if (this.paymentMethod == "CASH") {
          this.cashValidate = "";
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.isCash = true;
          this.isTransfer = false;
          this.isPos = false;
          this.isPosCash = false;
          this.isPosTransfer = false;
          this.isCashTransfer = false;
          this.orderValidate = true;
        } else if (this.paymentMethod == "TRANSFER") {
          this.cashValidate = "";
          this.isTransfer = true;
          this.isCash = false;
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.isPos = false;
          this.isPosCash = false;
          this.isPosTransfer = false;
          this.isCashTransfer = false;
          this.orderValidate = true;
        } else if (this.paymentMethod == "POS") {
          this.cashValidate = "";
          this.isPos = true;
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.isTransfer = false;
          this.isCash = false;
          this.isPosCash = false;
          this.isPosTransfer = false;
          this.isCashTransfer = false;
          this.orderValidate = true;
        } else if (this.paymentMethod == "POS/TRANSFER") {
          this.cashValidate = "";
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.isCash = false;
          this.isTransfer = false;
          this.isPos = false;
          this.isPosCash = false;
          this.cashValidate = "";
          this.isCashTransfer = false;
          this.isPosTransfer = true;
          this.orderValidate = true;
        } else if (this.paymentMethod == "CASH/POS") {
          this.cashValidate = "";
          this.isCash = false;
          this.isTransfer = false;
          this.isPos = false;
          this.isPosTransfer = false;
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.cashValidate = "";
          this.isPosCash = true;
          this.orderValidate = true;
        } else if (this.paymentMethod == "CASH/TRANSFER") {
          this.cashValidate = "";
          this.isCash = false;
          this.isTransfer = false;
          this.isPos = false;
          this.isPosTransfer = false;
          this.cashValidate = "";
          this.isPosCash = false;
          this.cash = "";
          this.posAmount = "";
          this.transferAmount = "";
          this.isCashTransfer = true;
          this.orderValidate = true;
        } else {
          this.isCash = false;
          this.cashValidate = "";
          this.orderValidate = false;
        }
      },
      cash: function () {
        if (this.paymentMethod == "CASH/POS") {
          this.calculatePos;
        } else if (this.paymentMethod == "CASH/TRANSFER") {
          this.calculatePos;
        } else if (this.paymentMethod == "POS/TRANSFER") {
          this.calculatePos;
        } else {
          this.calculateCash;
        }
      },
      posAmount: function () {
        if (this.paymentMethod == "CASH/POS") {
          this.calculatePos;
        } else if (this.paymentMethod == "CASH/TRANSFER") {
          this.calculatePos;
        } else if (this.paymentMethod == "POS/TRANSFER") {
          this.calculatePos;
        } else {
          this.calculatePosCash;
        }
      },
      transferAmount: function () {
        if (this.paymentMethod == "CASH/POS") {
          this.calculatePos;
        } else if (this.paymentMethod == "CASH/TRANSFER") {
          this.calculatePos;
        } else if (this.paymentMethod == "POS/TRANSFER") {
          this.calculatePos;
        } else {
          this.calculateTransferCash;
        }
      },
      // posAmount: function () {
      // 	this.calculatePos
      // },
      // transferAmount: function () {
      // 	this.calculatePos
      // },
      posCash: function () {},
      searchData: function () {
        this.getSearchResult();
      },
    },
    computed: {
      calculateCash() {
        // var enterAmount = parseInt(this.posAmount + this.transferAmount)
        if (this.catch == 0) {
          this.orderValidate = true;
        } else if (this.cash > this.totalPrice) {
          this.cashValidate = parseInt(this.cash - this.totalPrice);
          this.orderValidate = false;
        } else if (this.cash < this.totalPrice) {
          this.orderValidate = true;
          this.cashValidate = "Cash not enough";
        } else {
          this.cashValidate = "";
          this.orderValidate = false;
        }
      },
      calculatePosCash() {
        // var enterAmount = parseInt(this.posAmount + this.transferAmount)
        if (this.posAmount == 0) {
          this.orderValidate = true;
        } else if (this.posAmount > this.totalPrice) {
          this.cashValidate = parseInt(this.posAmount - this.totalPrice);
          this.orderValidate = false;
        } else if (this.posAmount < this.totalPrice) {
          this.orderValidate = true;
          this.cashValidate = "Not enough";
        } else {
          this.cashValidate = "";
          this.orderValidate = false;
        }
      },
      calculateTransferCash() {
        // var enterAmount = parseInt(this.posAmount + this.transferAmount)
        if (this.transferAmount == 0) {
          this.orderValidate = true;
        } else if (this.transferAmount > this.totalPrice) {
          this.cashValidate = parseInt(this.transferAmount - this.totalPrice);
          this.orderValidate = false;
        } else if (this.transferAmount < this.totalPrice) {
          this.orderValidate = true;
          this.cashValidate = "Not enough";
        } else {
          this.cashValidate = "";
          this.orderValidate = false;
        }
      },
      calculatePos() {
        var enterAmount = "";
        switch (this.paymentMethod) {
          case "POS/TRANSFER":
            enterAmount = parseInt(this.posAmount + this.transferAmount);
            break;
          case "CASH/POS":
            enterAmount = parseInt(this.posAmount + this.cash);
            break;
          case "CASH/TRANSFER":
            enterAmount = parseInt(this.cash + this.transferAmount);
        }
        console.log(enterAmount);
        if (
          this.posAmount == 0 &&
          this.transferAmount == 0 &&
          this.posCash == 0
        ) {
          this.orderValidate = true;
        } else if (enterAmount > this.totalPrice) {
          this.orderValidate = false;
          this.cashValidate = parseInt(enterAmount - this.totalPrice);
        } else if (enterAmount < this.totalPrice) {
          this.orderValidate = true;
          this.cashValidate =
            "Cash not enough " + parseInt(enterAmount - this.totalPrice);
        } else {
          this.orderValidate = false;
          this.cashValidate = "";
        }
      },
    },
    methods: {
      getProductCategory() {
        axios
          .post(siteUrl + "Api/getCategory")
          .then((response) => {
            // console.log(response.data)
            this.categories = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getSearchResult() {
        // this.searchData = ""

        let fm = new FormData();
        fm.append("searchData", this.searchData);
        axios
          .post(siteUrl + "Api/getSearchResult", fm)
          .then((response) => {
            // console.log(response.data)
            if (response.data == "Not Found") {
              this.errorMessage =
                "Search for " + this.searchData + " " + response.data;
              this.searchMessage = "";
            } else {
              this.searchMessage = "Search result for " + this.searchData;
              this.errorMessage = false;
              this.products = response.data;
              if (this.searchData == "") {
                this.searchMessage = "";
              }
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getProducts() {
        axios
          .get(siteUrl + "Api/getProducts")
          .then((response) => {
            // console.log(response.data)
            this.products = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      searchByCategory(item) {
        this.searchMessage = "";
        this.isLoading = true;
        setTimeout(() => {
          let fm = new FormData();
          fm.append("searchData", item);
          axios
            .post(siteUrl + "Api/searchByCategory", fm)
            .then((response) => {
              if (response.data == "not found") {
                this.isLoading = false;
                this.searchMessage = " ";
                this.errorMessage = "Search for " + item + " " + response.data;
              } else {
                this.isLoading = false;
                this.errorMessage = false;
                this.searchMessage = "Search result for " + item;
                this.products = response.data;
              }
            })
            .catch((error) => {
              console.log(error);
            });
        }, 2000);
      },
      fetchCheckList() {
        axios
          .post(siteUrl + "Api/fetchCheckList")
          .then((response) => {
            // console.log(response.data)
            this.checkListItem = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      addToCheckList(product) {
        this.addButtonState = true;
        product.code = this.existingTrackCode;
        let logForm = this.toFormData(product);
        axios
          .post(siteUrl + "Api/addToCheckList", logForm)
          .then((response) => {
            console.log(response.data.code);
            if (response.data.status == 0) {
              this.addButtonState = false;
              toastr.success(
                "Success",
                product.product_name + " added successfully"
              );
              this.fetchCheckList();
              // update total Price
              this.getTotalPrice();
            } else if (response.data.status == 2) {
              toastr.success(
                "Success",
                product.product_name + " added successfully"
              );
              this.getOrderByCode(response.data.code);
              this.getTotalPrice();
              this.fetchOnHold();
              this.addButtonState = false;
            } else if (response.data.status == 5) {
              toastr.error("", response.data.productName + " out of stock");
              this.addButtonState = false;
            } else {
              toastr.info(
                "",
                "You've already add " + response.data.productName + "."
              );
              this.addButtonState = false;
            }
          })
          .catch((error) => {
            this.addButtonState = false;
            console.log(error);
          });
      },
      getTotalPrice() {
        if (this.existingTrackCode) {
          var fm = new FormData();
          fm.append(code, this.existingTrackCode);
        }
        fm = "";
        axios
          .post(siteUrl + "Api/getTotalPrice", fm)
          .then((response) => {
            // console.log(response)
            this.totalPrice =
              '<span class="mdi mdi-rotate-left mdi-spin"></span>';
            setTimeout(() => {
              this.totalPrice = response.data;
            }, 1000);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getTotalSales() {
        axios
          .get(siteUrl + "Api/getTotalSalesByCashier")
          .then((response) => {
            // console.log(response)
            this.totalSales = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      updateQuantity(quantity, id, price, barcode) {
        let fm = new FormData();
        fm.append("id", id);
        fm.append("quantity", quantity);
        fm.append("price", price);
        fm.append("barcode", barcode);
        //console.log(quantity);
        axios
          .post(siteUrl + "Api/updateQuantity", fm)
          .then((response) => {
            console.log(response.data);
            if (response.data.status == 3) {
              this.maxValue = response.data.stock_in;
              toastr.error(
                "Info",
                response.data.productName +
                  " out of stock, " +
                  response.data.stock_in +
                  " remaining."
              );
            } else {
              this.maxValue = response.data.stock_in;
              this.getTotalPrice();
              this.fetchCheckList();
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      onHold() {
        axios
          .post(siteUrl + "Api/onHold")
          .then((response) => {
            console.log(response.data);
            if (response.data) {
              toastr.success("Success", "Successfully placed on hold");
              // this.countOnHold = response.data
              window.location.reload();
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      fetchOnHold() {
        axios
          .post(siteUrl + "Api/fetchOnHold")
          .then((response) => {
            // console.log(response)
            this.customerOnHold = response.data;
            // this.countOnHold = response.data.count
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getOrderByCode(code) {
        // console.log(code)
        this.existingTrackCode = code;
        let fm = new FormData();
        fm.append("searchData", code);
        axios
          .post(siteUrl + "Api/getOrderByCode", fm)
          .then((response) => {
            console.log(response.data);
            if (response.data.status == 1) {
              this.getResultFromCode = true;
              this.totalPrice = response.data.price;
              this.existingTrackCode = response.data.result[0].tracking_code;
              console.log(this.existingTrackCode);
              // if (this.checkListItem.length > 0) {
              //   toastr.info("info", "Item on checklist")
              //   return
              // }
              this.checkListItem = response.data.result;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deleteOnHold(value) {
        let logForm = new FormData();
        logForm.append("trackCode", value);
        axios
          .post(siteUrl + "Api/deleteOnHold", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data == 1) {
              toastr.success("Success", "Deleted Successfully");
              setTimeout(() => {
                window.location.reload();
              }, 1200);
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      completeOnHold() {
        this.transactionLoading = true;
        this.orderValidate = true;
        let logForm = new FormData();
        logForm.append("paymentMethod", this.paymentMethod);
        logForm.append("cashPaid", this.cash);
        logForm.append("posPaid", this.posAmount);
        logForm.append("transferPaid", this.transferAmount);
        logForm.append("userChange", this.cashValidate);
        logForm.append("tracking_code", this.existingTrackCode);
        axios
          .post(siteUrl + "Api/completeOnHold", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data.status == 1) {
              this.transactionLoading = false;
              this.transactionSuccessful = true;
              setTimeout(() => {
                window.location.href =
                  siteUrl + "print_receipt/" + response.data.id;
              }, 2000);
            } else {
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      confirmOrder() {
        console.log(this.transferAmount);
        this.transactionLoading = true;
        this.orderValidate = true;
        let logForm = new FormData();
        logForm.append("paymentMethod", this.paymentMethod);
        logForm.append("cashPaid", this.cash);
        logForm.append("posPaid", this.posAmount);
        logForm.append("transferPaid", this.transferAmount);
        logForm.append("userChange", this.cashValidate);
        axios
          .post(siteUrl + "Api/confirmOrder", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data.status == 1) {
              this.transactionLoading = false;
              this.transactionSuccessful = true;
              setTimeout(() => {
                window.location.href =
                  siteUrl + "print_receipt/" + response.data.id;
              }, 2000);
            } else {
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      clearList(trackCode) {
        if (this.existingTrackCode) {
          var fm = new FormData();
          fm.append("code", this.existingTrackCode);
        }
        axios
          .post(siteUrl + "Api/clearList", fm)
          .then((response) => {
            // console.log(response)
            if (response.data == 1) {
              toastr.success("Success", "Deleted Successfully");
              setTimeout(() => {
                window.location.reload();
              }, 2000);
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deleteItem(id, status) {
        let fm = new FormData();
        fm.append("id", id);
        fm.append("status", status);
        axios
          .post(siteUrl + "Api/deleteItem", fm)
          .then((response) => {
            //	console.log(response)
            if (response.data.status == 1) {
              toastr.success(
                "Success",
                response.data.product + " Deleted Successfully"
              );
              setTimeout(() => {
                window.location.reload();
              }, 1500);
            }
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

if (document.getElementById("change")) {
  const user = new Vue({
    el: "#change",
    data: {
      userDetails: {
        currentPassword: "",
        newPassword: "",
        confirmPassword: "",
      },
      buttonState: false,
    },
    validations: {
      userDetails: {
        currentPassword: {
          required,
        },
        newPassword: {
          required,
        },
        confirmPassword: {
          required,
          sameAsPassword: sameAs("newPassword"),
        },
      },
    },
    methods: {
      updatePassword() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.userDetails.$touch();
        if (this.$v.userDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        let logForm = this.toFormData(this.userDetails);
        axios
          .post(siteUrl + "Api/updatePassword", logForm)
          .then((response) => {
            // console.log(response.data)
            if (response.data == 1) {
              toastr.success("", "Password updated successfully");
              setTimeout(() => {
                window.location.href = siteUrl + "Api/logout";
              }, 1500);
            } else if ((response.data = 2)) {
              toastr.error("", "Current password incorrect");
            }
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
