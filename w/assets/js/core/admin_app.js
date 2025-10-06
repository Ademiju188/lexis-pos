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
if (document.getElementById("home")) {
  var app = new Vue({
    el: "#home",
    data: {
      totalSales: 0,
      totalProfit: 0,
      totalCustomer: 0,
      shelfValue: 0,
      storeValue: 0,
      cashier: {
        totalAmount: 0,
        name: "",
      },
      topSellingItem: {
        name: "",
        value: 0,
      },
      leastSellingItem: "",
      transactions: [],
      runningProduct: [],
      recentActivity: [],
    },
    mounted() {
      // call totalSales
      this.getTotalSales();
      // totalProduct
      this.getTotalProfit();
      // availableStock
      this.getTotalCustomer();
      // shelf value
      this.getShelfInventory();
      // store value
      this.getStoreInventory();
      // get top selling cashier
      this.topSellingCashier();
      // get top selling product
      this.getTopSellingItem();
      // get leastSellingItem
      this.getLeastSellingItem();
      // get recent recentActivity
      this.getRecentActivity();
      // get top 5 transaction
      this.getLastTransaction();
      //
      this.getRunningProduct();
    },
    methods: {
      getTotalSales() {
        axios
          .get(siteUrl + "AjaxRequest/getTotalSales")
          .then((response) => {
            console.log(response);
            this.totalSales = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getTotalProfit() {
        axios
          .get(siteUrl + "AjaxRequest/getTotalProfit")
          .then((response) => {
            console.log(response);
            if (response.data[0].profit == null) {
              this.totalProfit = 0;
            } else {
              this.totalProfit = response.data[0].profit;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getTotalCustomer() {
        axios
          .get(siteUrl + "AjaxRequest/getTotalCustomer")
          .then((response) => {
            console.log(response);
            this.totalCustomer = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },

      getShelfInventory() {
        axios
          .get(siteUrl + "AjaxRequest/getShelfInventory")
          .then((response) => {
            console.log(response);
            this.shelfValue = response.data[0].value;
          })
          .catch((error) => {
            console.log(error);
          });
      },

      getStoreInventory() {
        axios
          .get(siteUrl + "AjaxRequest/getStoreInventory")
          .then((response) => {
            console.log(response);
            this.storeValue = response.data[0].value;
          })
          .catch((error) => {
            console.log(error);
          });
      },

      topSellingCashier() {
        axios
          .get(siteUrl + "AjaxRequest/topSellingCashier")
          .then((response) => {
            console.log(response.data);
            this.cashier.totalAmount = response.data[0].amount;
            this.cashier.name = response.data[0].cashier;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getTopSellingItem() {
        axios
          .get(siteUrl + "AjaxRequest/getTopSellingItem")
          .then((response) => {
            console.log(response.data);
            this.topSellingItem.value = response.data[0].qty;
            this.topSellingItem.name = response.data[0].product_name;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getLeastSellingItem() {
        axios
          .get(siteUrl + "AjaxRequest/getLeastSellingItem")
          .then((response) => {
            console.log(response.data);
            this.leastSellingItem = response.data[0].product_name;
          })
          .catch((error) => {
            console.log(error);
          });
      },

      getLastTransaction() {
        axios
          .get(siteUrl + "AjaxRequest/getLastTransaction")
          .then((response) => {
            this.transactions = response.data;
          })
          .then((error) => {
            console.log(error);
          });
      },
      getRecentActivity() {
        axios
          .get(siteUrl + "AjaxRequest/getRecentActivity")
          .then((response) => {
            console.log(response.data);
            this.recentActivity = response.data;
          })
          .then((error) => {
            console.log(error);
          });
      },
      getRunningProduct() {
        axios
          .get(siteUrl + "AjaxRequest/getRunningProduct")
          .then((response) => {
            console.log(response.data);
            this.runningProduct = response.data;
          })
          .then((error) => {
            console.log(error);
          });
      },
    },
  });
  setInterval(() => {
    app.getLastTransaction();
  }, 1000);
}

if (document.getElementById("company")) {
  var app = new Vue({
    el: "#company",
    data: {
      companyDetails: {
        name: "",
        email: "",
        tel: "",
        owerName: "",
        address: "",
        vat: "",
        licenseNumber: "",
        remark: "",
        image: "",
      },
      imageUrl: "",
      logo: "",
      buttonState: false,
      buttonValue: "Update Details",
      isEdit: true,
    },
    mounted() {
      this.getCompanyDetails();
    },
    validations: {
      companyDetails: {
        name: {
          required,
        },
        email: {
          required,
          email,
        },
        tel: {
          required,
        },
        owerName: {
          required,
        },
        address: {
          required,
        },
        vat: {
          required,
        },
        licenseNumber: {
          required,
        },
        remark: {
          required,
        },
      },
    },
    methods: {
      saveDetails() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.companyDetails.$touch();
        if (this.$v.companyDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        let logForm = this.toFormData(this.companyDetails);
        var config = {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        };
        axios
          .post(siteUrl + "AjaxRequest/saveCompanyDetails", logForm, config)
          .then((response) => {
            // console.log(response);
            if (response.data == 1) {
              toastr.success("Success", "Compay details updated successfully");
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      onFileChange(event) {
        var file = event.target.files[0];
        this.imageUrl = URL.createObjectURL(file);
        this.companyDetails.image = file;
      },
      getCompanyDetails() {
        axios
          .get(siteUrl + "AjaxRequest/getCompanyDetails")
          .then((response) => {
            console.log(response);
            var object = response.data;
            this.logo = siteUrl + "uploads/" + object[0].logo;
            for (var key in object) {
              if (object.hasOwnProperty(key)) {
                this.companyDetails = object[key];
              }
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

if (document.getElementById("category")) {
  var app = new Vue({
    el: "#category",
    data: {
      categoryName: "",
      buttonState: false,
      buttonValue: "Create Category",
      isExist: false,
      categories: [],
      subCategory: {
        name: "",
        category: "",
        color: "",
      },
      subButtonState: false,
      subButtonValue: "Create Subcategory",
      isSubcatExist: false,
      deleteCategoryButton: "Proceed",
      deleteCategoryState: false,
    },
    mounted() {
      // get all category
      this.getAllCategory();
      // get edit category
      //this.getEditCategory();
    },
    watch: {
      categoryName: function () {
        this.checkCategory();
      },
      "subCategory.name": function () {
        this.checksubCategory();
      },
    },
    validations: {
      categoryName: {
        required,
      },
      subCategory: {
        name: {
          required,
        },
        category: {
          required,
        },
        color: {
          required,
        },
      },
    },
    methods: {
      checkCategory() {
        let logForm = new FormData();
        logForm.append("categoryName", this.categoryName);
        axios
          .post(siteUrl + "AjaxRequest/checkCategory", logForm)
          .then((response) => {
            if (response.data == 1) {
              this.buttonState = true;
              this.isExist = true;
            } else {
              this.isExist = false;
              this.buttonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      addCategory() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.categoryName.$touch();
        if (this.$v.categoryName.$invalid) {
          this.buttonState = false;
          return;
        }
        let logForm = new FormData();
        logForm.append("categoryName", this.categoryName);
        axios
          .post(siteUrl + "AjaxRequest/addCategory", logForm)
          .then((response) => {
            toastr.success("Success", "Category created successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getAllCategory() {
        axios
          .get(siteUrl + "AjaxRequest/getAllCategory")
          .then((response) => {
            //console.log(response)
            var object = response.data;
            this.categories = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      createProduct(category, subcategory) {
        console.log(category + " " + subcategory);
        window.location = siteUrl + "product/" + category + "/" + subcategory;
      },
      editCategory(id) {
        window.location.href = siteUrl + "pages/edit_category/" + id;
      },
      editSubcategory(id) {
        window.location.href = siteUrl + "pages/edit_subcategory/" + id;
      },
      deleteCategory(id) {
        this.deleteCategoryState = true;
        this.deleteCategoryState = "<i class='mdi mdi-spin mdi-reload'></i>";
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deleteCategory", logForm)
          .then((response) => {
            toastr.success("Success", "Category deleted successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },

      checksubCategory() {
        let logForm = new FormData();
        logForm.append("sub_category", this.subCategory.name);
        axios
          .post(siteUrl + "AjaxRequest/checksubCategory", logForm)
          .then((response) => {
            if (response.data == 1) {
              this.subButtonState = true;
              this.isSubcatExist = true;
            } else {
              this.isSubcatExist = false;
              this.subButtonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      addSubCategory() {
        this.subButtonState = true;
        //it will validate all fields
        this.$v.subCategory.$touch();
        if (this.$v.subCategory.$invalid) {
          this.subButtonState = false;
          return;
        }
        // console.log("helo")
        let logForm = this.toFormData(this.subCategory);
        axios
          .post(siteUrl + "AjaxRequest/addSubCategory", logForm)
          .then((response) => {
            toastr.success("Success", "Subcategory created successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deleteSubcategory(id) {
        this.deleteCategoryState = true;
        this.deleteCategoryState = "<i class='mdi mdi-spin mdi-reload'></i>";
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deleteSubcategory", logForm)
          .then((response) => {
            toastr.success("Success", "Subcategory deleted successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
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

if (document.getElementById("editCategory")) {
  var app = new Vue({
    el: "#editCategory",
    data: {
      categoryName: "",
      buttonState: false,
      buttonValue: "Edit Category",
      isExist: false,
    },
    mounted() {
      // get edit category
      this.getEditCategory();
      // get edit
    },
    watch: {
      categoryName: function () {
        this.checkCategory();
      },
    },
    validations: {
      categoryName: {
        required,
      },
    },
    methods: {
      checkCategory() {
        let logForm = new FormData();
        logForm.append("categoryName", this.categoryName);
        axios
          .post(siteUrl + "AjaxRequest/checkCategory", logForm)
          .then((response) => {
            if (response.data == 1) {
              this.buttonState = true;
              this.isExist = true;
            } else {
              this.isExist = false;
              this.buttonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getEditCategory() {
        if (document.getElementById("categoryId")) {
          let id = document.getElementById("categoryId").value;
          let logForm = new FormData();
          logForm.append("id", id);
          axios
            .post(siteUrl + "AjaxRequest/getEditCategory", logForm)
            .then((response) => {
              console.log(response);
              var object = response.data;
              this.categoryName = response.data[0].category_name;
            })
            .catch((error) => {
              console.log(error);
            });
        }
      },
      updateCategory() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.categoryName.$touch();
        if (this.$v.categoryName.$invalid) {
          this.buttonState = false;
          return;
        }
        let id = document.getElementById("categoryId").value;
        let logForm = new FormData();
        logForm.append("categoryName", this.categoryName);
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/updateCategory", logForm)
          .then((response) => {
            toastr.success("Success", "Category updated successfully");
            setTimeout(() => {
              window.location.href = siteUrl + "pages/category";
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getEditSubcategory() {
        let id = document.getElementById("sub").value;
        console.log(id);
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/getEditSubcategory", logForm)
          .then((response) => {
            console.log(response);
            var object = response.data;
            this.subCategories = response.data;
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

if (document.getElementById("editSubcategory")) {
  const editSub = new Vue({
    el: "#editSubcategory",
    data: {
      isSubcatExist: false,
      subCategories: [],
      subCategory: {
        name: "",
        category: "",
        color: "",
      },
      categories: [],
      subButtonState: false,
      isSubcatExist: false,
      subButtonValue: "Update Subcategory",
    },
    mounted() {
      // get edit category
      this.getEditSubcategory();
      // get all categories
      this.getAllCategory();
    },
    watch: {
      "subCategory.name": function () {
        this.checksubCategory();
      },
    },

    validations: {
      subCategory: {
        name: {
          required,
        },
        category: {
          required,
        },
        color: {
          required,
        },
      },
    },
    methods: {
      getAllCategory() {
        axios
          .get(siteUrl + "AjaxRequest/getAllCategory")
          .then((response) => {
            //console.log(response)
            var object = response.data;
            this.categories = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      // checksubCategory() {
      //   let logForm = new FormData()
      //   logForm.append("sub_category", this.subCategory.name)
      //   axios
      //     .post(siteUrl + "AjaxRequest/checksubCategory", logForm)
      //     .then((response) => {
      //       if (response.data == 1) {
      //         this.subButtonState = true
      //         this.isSubcatExist = true
      //       } else {
      //         this.isSubcatExist = false
      //         this.subButtonState = false
      //       }
      //     })
      //     .catch((error) => {
      //       console.log(error)
      //     })
      // },
      getEditSubcategory() {
        if (document.getElementById("ids")) {
          let id = document.getElementById("ids").value;
          let logForm = new FormData();
          logForm.append("id", id);
          axios
            .post(siteUrl + "AjaxRequest/getEditSubcategory", logForm)
            .then((response) => {
              console.log(response.data);
              this.subCategory.name = response.data[0].sub_category;
              this.subCategory.color = response.data[0].color;
              this.subCategory.category = response.data[0].category;
            })
            .catch((error) => {
              console.log(error);
            });
        }
      },
      updateSubcategory() {
        this.subButtonState = true;
        //it will validate all fields
        this.$v.subCategory.$touch();
        if (this.$v.subCategory.$invalid) {
          this.subButtonState = false;
          return;
        }
        let id = document.getElementById("ids").value;
        this.subCategory.id = id;
        let logForm = this.toFormData(this.subCategory);
        axios
          .post(siteUrl + "AjaxRequest/updateSubcategory", logForm)
          .then((response) => {
            //console.log(response.data)
            toastr.success("Success", "Subcategory updated successfully");
            setTimeout(() => {
              window.location.href = siteUrl + "pages/stock_category";
            }, 1500);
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

if (document.getElementById("product")) {
  const product = new Vue({
    el: "#product",
    data: {
      product: {
        name: "",
        retailPrice: "",
        wholesalePrice: "",
        supplier: "",
        barcode: "",
        stock_in: "",
        costPrice: "",
        reOrderLevel: "",
      },
      suppliers: [],
      subcategories: [],
      buttonState: false,
      buttonValue: "Create Product",
      isProductExist: false,
      deleteProductButton: "Proceed",
      uploadButtonValue: "Proceed",
      errorMessage: "",
      successMessage: "",
      csvFile: "",
    },
    mounted() {
      // get all category
      this.getAllSuppliers();
      // get all subcategory
      this.getAllSubcategory();
    },
    watch: {
      "product.name": function () {
        this.checkProduct();
      },
    },
    validations: {
      product: {
        name: {
          required,
        },
        retailPrice: {
          required,
        },
        wholesalePrice: {
          required,
        },
        supplier: {
          required,
        },
        barcode: {
          required,
        },
        stock_in: {
          required,
        },
        costPrice: {
          required,
        },
        reOrderLevel: {
          required,
        },
      },
    },
    methods: {
      getAllSuppliers() {
        axios
          .get(siteUrl + "AjaxRequest/getAllSuppliers")
          .then((response) => {
            // console.log(response)
            var object = response.data;
            this.suppliers = object;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getAllSubcategory() {
        axios
          .get(siteUrl + "AjaxRequest/getAllSubcategory")
          .then((response) => {
            // console.log(response)
            var object = response.data;
            this.subcategories = object;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      checkProduct() {
        let logForm = new FormData();
        logForm.append("name", this.product.name);
        axios
          .post(siteUrl + "AjaxRequest/checkProduct", logForm)
          .then((response) => {
            // console.log(response)
            if (response.data == 1) {
              this.buttonState = true;
              this.isProductExist = true;
            } else {
              this.isProductExist = false;
              this.buttonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },

      editProduct(id) {
        window.location.href = siteUrl + "pages/edit_product/" + id;
      },

      addProduct() {
        this.buttonState = true;
        // this.$v.product.$touch()
        // if (this.$v.product.$invalid) {
        //   this.buttonState = false
        //   return
        // }
        if (
          document.getElementById("category_url") &&
          document.getElementById("subcategory_url")
        ) {
          var cat = document.getElementById("category_url").value;
          var subcat = document.getElementById("subcategory_url").value;
        }
        this.product.category = cat;
        this.product.subcategory = subcat;
        let logForm = this.toFormData(this.product);
        axios
          .post(siteUrl + "AjaxRequest/addProduct", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data == 1) {
              toastr.success("Success", "Product successfully added");
              setTimeout(() => {
                window.location.reload();
              }, 2000);
            }
          })
          .catch((error) => {
            this.buttonState = false;
            console.log(error);
          });
      },
      deleteProduct(id) {
        this.buttonState = true;
        this.deleteProductButton = "<i class='mdi mdi-spin mdi-reload'></i>";
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deleteProduct", logForm)
          .then((response) => {
            toastr.success("Success", "Product successfully deleted");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },

      handleCsvFile(event) {
        var file = event.target.files[0];
        this.csvFile = file;
      },

      uploadCsvFile() {
        // call the clear message methods
        this.clearMessage();
        // activate the buttonState
        this.buttonState = true;
        //it will validate all fields
        this.uploadButtonValue = "Importing...";
        if (
          document.getElementById("category_url") &&
          document.getElementById("subcategory_url")
        ) {
          var cat = document.getElementById("category_url").value;
          var subcat = document.getElementById("subcategory_url").value;
        }
        let logForm = new FormData();
        logForm.append("csvFile", this.csvFile);
        logForm.append("category", cat);
        logForm.append("subcategory", subcat);
        var config = {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        };
        axios
          .post(siteUrl + "AjaxRequest/uploadCsvFile", logForm, config)
          .then((response) => {
            // console.log(response);
            if (response.data == 1) {
              this.successMessage = "Data imported successfully";
              this.uploadButtonValue = "Done";
              setTimeout(() => {
                window.location.reload();
              }, 3000);
            } else if (response.data.status == 3) {
              this.errorMessage = response.data.error;
              // deactivate the buttonState
              this.buttonState = false;
              //change the button value
              this.uploadButtonValue = "Proceed.";
            } else {
              this.errorMessage =
                "There seems to be an error with the file data";
              // deactivate the buttonState
              this.buttonState = false;
              //change the button value
              this.uploadButtonValue = "Proceed.";
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      clearMessage() {
        // set the value back to empty string
        this.errorMessage = "";
        this.successMessage = "";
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

if (document.getElementById("shelf")) {
  const product = new Vue({
    el: "#shelf",
    data: {
      searchData: "",
      result: [],
      linksGenerate: "",
    },
    mounted() {
      // get all category
      this.getDataByPagination();
      // get all subcategory
      // this.getAllSubcategory();
    },
    watch: {
      searchData: function () {
        this.fetchData();
      },
    },
    methods: {
      // getDataByPagination() {
      //   axios
      //     .get(siteUrl + "AjaxRequest/getDataByPagination")
      //     .then((response) => {
      //       console.log(response.data);
      //       var object = response.data;
      //       this.result = object.shelfs;
      //       this.linksGenerate = object.links;
      //     })
      //     .catch((error) => {
      //       console.log(error);
      //     });
      // },

      fetchData() {
        let fm = new FormData();
        fm.append("searchData", this.searchData);
        axios
          .post(siteUrl + "AjaxRequest/getSearchResult", fm)
          .then((response) => {
            console.log(response.data);
            var object = response.data;
            this.result = object;
          })
          .catch((error) => {
            console.log(error);
          });
      },
    },
  });
}

if (document.getElementById("editProduct")) {
  const product = new Vue({
    el: "#editProduct",
    data: {
      product: {
        name: "",
        retailPrice: "",
        wholesalePrice: "",
        supplier: "",
        barcode: "",
        stock_in: "",
        costPrice: "",
      },
      suppliers: [],
      buttonState: false,
      buttonValue: "Update Product",
      isProductExist: false,
      deleteProductButton: "Proceed",
    },
    mounted() {
      // get product by ID
      this.getEditProduct();
      // get all category
      this.getAllSuppliers();
    },
    validations: {
      product: {
        name: {
          required,
        },
        retailPrice: {
          required,
        },
        wholesalePrice: {
          required,
        },
        supplier: {
          required,
        },
        barcode: {
          required,
        },
        stock_in: {
          required,
        },
        costPrice: {
          required,
        },
      },
    },
    methods: {
      getAllSuppliers() {
        axios
          .get(siteUrl + "AjaxRequest/getAllSuppliers")
          .then((response) => {
            // console.log(response)
            var object = response.data;
            this.suppliers = object;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      // checkProduct() {
      // 	let logForm = new FormData()
      // 	logForm.append("name", this.product.name)
      // 	axios
      // 		.post(siteUrl + "AjaxRequest/checkProduct", logForm)
      // 		.then((response) => {
      // 			// console.log(response)
      // 			if (response.data == 1) {
      // 				this.isProductExist = true
      // 			} else {
      // 				this.isProductExist = false
      // 			}
      // 		})
      // 		.catch((error) => {
      // 			console.log(error)
      // 		})
      // },
      getEditProduct() {
        if (document.getElementById("ids")) {
          let id = document.getElementById("ids").value;
          let logForm = new FormData();
          logForm.append("id", id);
          axios
            .post(siteUrl + "AjaxRequest/getEditProduct", logForm)
            .then((response) => {
              // console.log(response.data)
              this.product.name = response.data[0].product_name;
              this.product.retailPrice = response.data[0].retail_price;
              this.product.wholesalePrice = response.data[0].wholesale_price;
              this.product.supplier = response.data[0].supplier;
              this.product.barcode = response.data[0].barcode;
              this.product.stock_in = response.data[0].stock_in;
              this.product.costPrice = response.data[0].cost_price;
            })
            .catch((error) => {
              console.log(error);
            });
        }
      },
      updateProduct() {
        this.subButtonState = true;
        //it will validate all fields
        this.$v.product.$touch();
        if (this.$v.product.$invalid) {
          this.subButtonState = false;
          return;
        }
        let id = document.getElementById("ids").value;
        this.product.id = id;
        let logForm = this.toFormData(this.product);
        axios
          .post(siteUrl + "AjaxRequest/updateProduct", logForm)
          .then((response) => {
            console.log(response.data);
            toastr.success("Success", "Product updated successfully");
            // setTimeout(() => {
            // 	window.location.href = siteUrl + "pages/product"
            // }, 1500)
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

if (document.getElementById("pricePlan")) {
  var app = new Vue({
    el: "#pricePlan",
    data: {
      pricePlan: {
        retail: false,
        wholesale: false,
      },
      buttonState: false,
      buttonValue: "Update Plan",
    },
    mounted() {
      this.getPricePlan();
    },
    methods: {
      updatePricePlan() {
        this.buttonState = true;
        //it will validate all fields
        let logForm = this.toFormData(this.pricePlan);
        axios
          .post(siteUrl + "AjaxRequest/updatePricePlan", logForm)
          .then((response) => {
            //console.log(response)
            if (response.data == 1) {
              toastr.success("Success", "Price Plan Updated successfully");
              this.buttonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getPricePlan() {
        axios
          .get(siteUrl + "AjaxRequest/getPricePlan")
          .then((response) => {
            console.log(response);
            var objects = response.data[0].switch_price;
            if (objects == 0) {
              this.pricePlan.wholesale = false;
              this.pricePlan.retail = true;
            } else if (objects == 1) {
              this.pricePlan.wholesale = true;
              this.pricePlan.retail = false;
            } else if (objects == 2) {
              this.pricePlan.wholesale = true;
              this.pricePlan.retail = true;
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

if (document.getElementById("control")) {
  var app = new Vue({
    el: "#control",
    data: {
      userDetails: {
        name: "",
        email: "",
        username: "",
        gender: "",
        rank: "",
        password: "",
        cpassword: "",
      },
      // editUser: {
      //   name: "",
      //   email: "",
      //   password: "",
      //   cpassword: "",
      // },
      roles: ["Admin", "Cashier", "Store", "Manager"],
      genders: ["Male", "Female", "Others"],
      buttonState: false,
      buttonValue: "Create User",
      isEdit: true,
    },
    mounted() {
      this.getUserByUsername();
    },
    validations: {
      userDetails: {
        name: {
          required,
        },
        email: {
          required,
          email,
        },
        username: {
          required,
        },
        gender: {
          required,
        },
        rank: {
          required,
        },
        password: {
          required,
        },
        cpassword: {
          required,
        },
      },
      // editUser: {
      //   name: {
      //     required,
      //   },
      //   email: {
      //     required,
      //     email,
      //   },
      //   password: {
      //     required,
      //   },
      //   cpassword: {
      //     required,
      //   },
      // },
    },
    watch: {
      "userDetails.username": function () {
        this.checkUsername();
      },
    },
    methods: {
      checkUsername() {
        let fm = new FormData();
        fm.append("username", this.userDetails.username);
        axios
          .post(siteUrl + "AjaxRequest/checkUsername", fm)
          .then((response) => {
            console.log(response.data);
            if (response.data == 1) {
              this.buttonState = true;
              toastr.error(
                "",
                this.userDetails.username + " already exist choose another"
              );
            } else {
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      createUser() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.userDetails.$touch();
        if (this.$v.userDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        let logForm = this.toFormData(this.userDetails);
        axios
          .post(siteUrl + "AjaxRequest/createUser", logForm)
          .then((response) => {
            if (response.data == 1) {
              toastr.success("Success", "User created successfully");
              setTimeout(() => {
                window.location.reload();
              }, 2000);
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deleteUser(id) {
        this.buttonState = true;
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deleteUser", logForm)
          .then((response) => {
            toastr.success("Success", "User deleted successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      activate(id) {
        this.buttonState = true;
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/activateUser", logForm)
          .then((response) => {
            toastr.success("Success", "User activated successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deActivate(id) {
        this.buttonState = true;
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deActivateUser", logForm)
          .then((response) => {
            toastr.success("Success", "User deactivated successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      editUser(user) {
        window.location.href = siteUrl + "pages/edit_user/" + user;
      },
      getUserByUsername() {
        if (document.getElementById("user_id")) {
          var id = document.getElementById("user_id").value;
        }
        //console.log(id)
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/getUserByUsername", logForm)
          .then((response) => {
            console.log(response);
            var object = response.data;
            for (var key in object) {
              if (object.hasOwnProperty(key)) {
                this.userDetails = object[key];
              }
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

if (document.getElementById("edit_user_page")) {
  var app = new Vue({
    el: "#edit_user_page",
    data: {
      userDetails: {
        name: "",
        email: "",
        password: "",
        cpassword: "",
      },
      buttonState: false,
    },
    mounted() {
      this.getUserByUsername();
    },
    validations: {
      userDetails: {
        name: {
          required,
        },
        email: {
          required,
          email,
        },
        password: {},
        cpassword: {
          sameAsPassword: sameAs("password"),
        },
      },
    },
    methods: {
      editUser(user) {
        window.location.href = siteUrl + "pages/edit_user/" + user;
      },
      getUserByUsername() {
        if (document.getElementById("user_id")) {
          var id = document.getElementById("user_id").value;
        }
        //console.log(id)
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/getUserByUsername", logForm)
          .then((response) => {
            console.log(response);
            var object = response.data[0];
            this.userDetails.name = object.name;
            this.userDetails.email = object.email;
            // for (var key in object) {
            //   if (object.hasOwnProperty(key)) {
            //     this.userDetails = object[key]
            //   }
            // }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      updateUser(id) {
        this.buttonState = true;
        this.$v.userDetails.$touch();
        if (this.$v.userDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        this.userDetails.id = id;
        let logForm = this.toFormData(this.userDetails);
        axios
          .post(siteUrl + "AjaxRequest/updateUser", logForm)
          .then((response) => {
            //console.log(response)
            if (response.data == 1) {
              toastr.success("Success", "User updated successfully");
              setTimeout(() => {
                window.location.href = siteUrl + "pages/users";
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

if (document.getElementById("add_roles")) {
  const roles = new Vue({
    el: "#add_roles",
    data: {
      pages: [
        { name: "Dashboard", value: false },
        { name: "Price plan", value: false },
        { name: "Stock category", value: false },
        { name: "Supplier", value: false },
        { name: "Shelf", value: false },
        { name: "Store", value: false },
        { name: "Transaction report", value: false },
        { name: "Sales report", value: false },
        { name: "Adjustment report", value: false },
        { name: "Stock report", value: false },
        { name: "Transfer report", value: false },
        { name: "Print receipt", value: false },
        { name: "Receive cash", value: false },
        { name: "Printed receipt", value: false },
        { name: "Staff", value: false },
        { name: "Roles & priv", value: false },
        { name: "Activity tracking", value: false },
        { name: "Transfer", value: false },
        { name: "Adjustment", value: false },
        { name: "Company Settings", value: false },
        { name: "New Item Report", value: false },
      ],
      allowPage: [],
      buttonState: false,
      rank: "",
    },
    mounted() {
      this.getUserAccess();
    },
    methods: {
      getUserAccess() {
        // get the PARAMS FROM url
        if (document.getElementById("user_role")) {
          $userRole = document.getElementById("user_role").value;
        }
        let fm = new FormData();
        fm.append("role", $userRole);
        axios
          .post(siteUrl + "AjaxRequest/getUserAccess", fm)
          .then((response) => {
            console.log(response.data);
            var object = response.data[0];
            this.rank = object.rank;
            console.log(this.pages);
            this.pages[0].value = object.dashboard == 1 ? true : false;
            this.pages[1].value = object.price_plan == 1 ? true : false;
            this.pages[2].value = object.stock_category == 1 ? true : false;
            this.pages[3].value = object.supplier == 1 ? true : false;
            this.pages[4].value = object.shelf == 1 ? true : false;
            this.pages[5].value = object.store == 1 ? true : false;
            this.pages[6].value =
              object.transactions_report == 1 ? true : false;
            this.pages[7].value = object.sales == 1 ? true : false;
            this.pages[8].value = object.adjustment_report == 1 ? true : false;
            this.pages[9].value = object.stock_report == 1 ? true : false;
            this.pages[10].value = object.transfer_report == 1 ? true : false;
            this.pages[11].value = object.print_receipt == 1 ? true : false;
            this.pages[12].value = object.receive_cash == 1 ? true : false;
            this.pages[13].value = object.printed_receipt == 1 ? true : false;
            this.pages[14].value = object.staff == 1 ? true : false;
            this.pages[15].value = object.roles == 1 ? true : false;
            this.pages[16].value = object.activity == 1 ? true : false;
            this.pages[17].value = object.transfer == 1 ? true : false;
            this.pages[18].value = object.adjustment == 1 ? true : false;
            this.pages[19].value = object.company == 1 ? true : false;
            this.pages[20].value = object.new_report == 1 ? true : false;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      updateUserRoles() {
        this.buttonState = true;
        //it will validate all fields
        this.pages.rank = this.rank;
        let logForm = new FormData();
        logForm.append("dashboard", this.pages[0].value);
        logForm.append("price_plan", this.pages[1].value);
        logForm.append("stock_category", this.pages[2].value);
        logForm.append("supplier", this.pages[3].value);
        logForm.append("shelf", this.pages[4].value);
        logForm.append("store", this.pages[5].value);
        logForm.append("transactions_report", this.pages[6].value);
        logForm.append("sales", this.pages[7].value);
        logForm.append("adjustment_report", this.pages[8].value);
        logForm.append("stock_report", this.pages[9].value);
        logForm.append("transfer_report", this.pages[10].value);
        logForm.append("print_receipt", this.pages[11].value);
        logForm.append("receive_cash", this.pages[12].value);
        logForm.append("printed_receipt", this.pages[13].value);
        logForm.append("staff", this.pages[14].value);
        logForm.append("roles", this.pages[15].value);
        logForm.append("activity", this.pages[16].value);
        logForm.append("transfer", this.pages[17].value);
        logForm.append("adjustment", this.pages[18].value);
        logForm.append("company", this.pages[19].value);
        logForm.append("new_item", this.pages[20].value);
        logForm.append("rank", this.rank);
        axios
          .post(siteUrl + "AjaxRequest/updateRoles", logForm)
          .then((response) => {
            console.log(response.data);
            if (response.data == 1) {
              toastr.success("Success", "Roles updated successfully");
              this.buttonState = false;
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

if (document.getElementById("supplier")) {
  var app = new Vue({
    el: "#supplier",
    data: {
      supplier: {
        name: "",
        email: "",
        tel: "",
      },
      buttonState: false,
      buttonValue: "Add Supplier",
      isExist: false,
      EditbuttonState: false,
    },
    mounted() {
      this.getEditSupplier();
    },
    watch: {
      "supplier.name": function () {
        this.checkSupplier();
      },
    },
    validations: {
      supplier: {
        name: {
          required,
        },
        email: {
          required,
        },
        tel: {
          required,
        },
      },
    },
    methods: {
      checkSupplier() {
        let logForm = new FormData();
        logForm.append("name", this.supplier.name);
        axios
          .post(siteUrl + "AjaxRequest/checkSupplier", logForm)
          .then((response) => {
            if (response.data == 1) {
              this.buttonState = true;
              this.isExist = true;
            } else {
              this.isExist = false;
              this.buttonState = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      addSupplier() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.supplier.$touch();
        if (this.$v.supplier.$invalid) {
          this.buttonState = false;
          return;
        }
        let logForm = this.toFormData(this.supplier);
        axios
          .post(siteUrl + "AjaxRequest/addSupplier", logForm)
          .then((response) => {
            // console.log(response)
            toastr.success("Success", "Supplier Created successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      editSupplier(id) {
        window.location.href = siteUrl + "pages/edit_supplier/" + id;
      },
      getEditSupplier() {
        this.buttonState = false;
        if (document.getElementById("supplier_id")) {
          var id = document.getElementById("supplier_id").value;
        }
        console.log(id);
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/getEditSupplier", logForm)
          .then((response) => {
            console.log(response);
            var object = response.data;
            for (var key in object) {
              if (object.hasOwnProperty(key)) {
                this.supplier = object[key];
              }
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      updateSupplier(value) {
        this.EditbuttonState = true;
        //it will validate all fields
        this.$v.supplier.$touch();
        if (this.$v.supplier.$invalid) {
          this.EditbuttonState = false;
          return;
        }
        this.supplier.id = value;
        let logForm = this.toFormData(this.supplier);
        axios
          .post(siteUrl + "AjaxRequest/updateSupplier", logForm)
          .then((response) => {
            toastr.success("Success", "Supplier updated successfully");
            setTimeout(() => {
              window.location.href = siteUrl + "pages/supplier";
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      deleteSupplier(id) {
        this.buttonState = true;
        let logForm = new FormData();
        logForm.append("id", id);
        axios
          .post(siteUrl + "AjaxRequest/deleteSupplier", logForm)
          .then((response) => {
            toastr.success("Success", "Supplier deleted successfully");
            setTimeout(() => {
              window.location.reload();
            }, 1500);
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

if (document.getElementById("adjust")) {
  var app = new Vue({
    el: "#adjust",
    data: {
      adjustDetails: {
        quantity: "",
        remark: "",
        supplier: "",
      },
      buttonState: false,
      suppliers: [],
    },
    mounted() {
      /* Get all Suppliers on MOUNTED HOOKS*/
      this.getSuppliers();
    },
    validations: {
      adjustDetails: {
        quantity: {
          required,
        },
        remark: {
          required,
        },
        supplier: {
          required,
        },
      },
    },
    methods: {
      updateAdjust(id) {
        this.buttonState = true;
        //it will validate all fields
        this.$v.adjustDetails.$touch();
        if (this.$v.adjustDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        this.adjustDetails.id = id;
        let logForm = this.toFormData(this.adjustDetails);
        axios
          .post(siteUrl + "AjaxRequest/updateAdjust", logForm)
          .then((response) => {
            console.log(response);
            toastr.success("Success", "Adjusted successfully");
            setTimeout(() => {
              window.location.href = siteUrl + "pages/store";
            }, 1500);
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getSuppliers() {
        axios
          .get(siteUrl + "AjaxRequest/getAllSuppliers")
          .then((response) => {
            console.log(response);
            this.suppliers = response.data;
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

if (document.getElementById("transfer")) {
  var app = new Vue({
    el: "#transfer",
    data: {
      transferDetails: {
        quantity: "",
        remark: "",
      },
      buttonState: false,
    },
    validations: {
      transferDetails: {
        quantity: {
          required,
        },
        remark: {
          required,
        },
      },
    },
    methods: {
      transferToShelf(id, store) {
        this.buttonState = true;
        //it will validate all fields
        this.$v.transferDetails.$touch();
        if (this.$v.transferDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        this.transferDetails.id = id;
        this.transferDetails.storeId = store;
        let logForm = this.toFormData(this.transferDetails);
        axios
          .post(siteUrl + "AjaxRequest/transferToShelf", logForm)
          .then((response) => {
            console.log(response);
            if (response.data == 5) {
              toastr.error("", "Item not enough from store");
              this.buttonState = false;
            } else if (response.data == 1) {
              toastr.success("", "Shelf updated successfully");
              setTimeout(() => {
                window.location.href = siteUrl + "pages/store";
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

if (document.querySelector("#tracking")) {
  var app = new Vue({
    el: "#tracking",
    data: {
      activities: [],
      successfulTrans: 0,
      pendingTrans: 0,
    },
    // updated() {
    //this.getSuccessfulTrans()
    //},
    mounted() {
      // this.getTotal()
    },
    methods: {
      getActivities() {
        axios
          .get(siteUrl + "AjaxRequest/getRecentActivity")
          .then((response) => {
            console.log(response);
            this.activities = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getSuccessfulTrans() {
        axios
          .get(siteUrl + "AjaxRequest/getTotalSales")
          .then((response) => {
            console.log(response.data);
            this.successfulTrans = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getPendingTrans() {
        axios
          .get(siteUrl + "AjaxRequest/getPendingTrans")
          .then((response) => {
            console.log(response.data);
            this.pendingTrans = response.data;
          })
          .catch((error) => {
            console.log(error);
          });
      },
    },
  });
  setInterval(() => {
    app.getSuccessfulTrans();
    app.getPendingTrans();
    // get pendingTrans
    app.getActivities();
  }, 1500);
}

if (document.getElementById("receive_cash")) {
  var app = new Vue({
    el: "#receive_cash",
    data: {
      buttonState: true,
      buttonValue: "Receive Cash",
      isEdit: true,
      output: "",
      amount: "",
    },
    mounted() {
      this.getCash();
      this.getTotalAmount();
    },
    methods: {
      getCash() {
        axios
          .get(siteUrl + "AjaxRequest/getReceiveCash")
          .then((response) => {
            console.log(response.data);
            this.output = response.data;
            if (response.data == 1) {
              //this.buttonState = true
              // toastr.error(
              // 	"",
              // 	this.userDetails.username + " already exist choose another"
              // )
            } else {
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      approveCash(code) {
        this.buttonState = true;
        console.log(code);
        let fm = new FormData();
        fm.append("user", code);
        axios
          .post(siteUrl + "AjaxRequest/receiveCash ", fm)
          .then((response) => {
            console.log(response.data);
            if (response.data == 1) {
              this.buttonState = true;
              toastr.success("Cash received");
              this.getCash();
            } else {
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
      getTotalAmount() {
        this.buttonState = true;
        axios
          .get(siteUrl + "AjaxRequest/getTotalSales")
          .then((response) => {
            console.log(response.data);
            this.amount = response.data;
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

if (document.getElementById("print_receipt")) {
  var app = new Vue({
    el: "#print_receipt",
    data: {
      buttonState: true,
      buttonValue: "Receive",
      isEdit: true,
      output: "",
    },
    mounted() {
      this.getReceipt();
    },
    methods: {
      getReceipt() {
        axios
          .get(siteUrl + "AjaxRequest/getReceipt")
          .then((response) => {
            console.log(response.data);
            this.output = response.data;
            if (response.data == 1) {
              //this.buttonState = true
              // toastr.error(
              // 	"",
              // 	this.userDetails.username + " already exist choose another"
              // )
            } else {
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

if (document.getElementById("endBusiness")) {
  var app = new Vue({
    el: "#endBusiness",
    data: {
      buttonState: false,
      buttonValue: "End Business",
      output: "",
    },
    methods: {
      endBusinessDay: function () {
        axios
          .post(siteUrl + "AjaxRequest/endBusinessDay")
          .then((response) => {
            console.log(response.data);
            this.output = response.data;
            if (response.data == 1) {
              //this.buttonState = true
              toastr.success("Successful", "Business Ended successfully");
              setTimeout(() => {
                window.location.reload();
              }, 2000);
            } else if (response.data == 3) {
              //this.buttonState = true
              toastr.warning("Warning", "Business already ended for today");
              setTimeout(() => {
                window.location.reload();
              }, 3000);
            } else {
              toastr.error(
                "Error",
                "There was an error while processing your request"
              );
            }
          })
          .catch((error) => {
            console.log(error);
          });
      },
    },
  });
}
