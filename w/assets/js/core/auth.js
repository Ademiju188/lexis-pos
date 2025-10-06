// site url
var siteUrl = document.getElementById("siteUrl").value;

// allow Vue to use Vuelidate and Validators
Vue.use(window.vuelidate.default);
const { required } = window.validators;

// check if ID exist
if (document.getElementById("login")) {
  // instantiate vue
  var vm = new Vue({
    el: "#login",
    data: {
      userDetails: {
        password: "",
        username: "",
      },
      buttonState: false,
      buttonValue: "Sign In",
      successMessage: "",
      errorMessage: "",
      user: "",
    },
    validations: {
      userDetails: {
        password: {
          required,
        },
        username: {
          required,
        },
      },
    },
    computed: {
      checkUser() {
        if (this.user == "") {
          return false;
        }
        return this.user;
      },
    },
    methods: {
      loginUser() {
        this.buttonState = true;
        //it will validate all fields
        this.$v.userDetails.$touch();
        if (this.$v.userDetails.$invalid) {
          this.buttonState = false;
          return;
        }
        //invalid, becomes true when a validations return false
        //you dont have validation error.
        this.buttonState = true;
        this.buttonValue = '<i class="fa fa-spinner fa-spin"></i> Processing';
        this.userDetails.campaign = this.user;
        let logForm = this.toFormData(this.userDetails);
        axios
          .post(siteUrl + "Api/loginUser", logForm)
          .then((response) => {
            console.log(response);
            if (response.data == "Cashier") {
              // login successful
              this.successMessage = "Login Sucessful, Redirecting";
              this.buttonValue =
                '<i class="mdi mdi-rotate-right mdi-spin"></i>';
              setTimeout(() => {
                window.location.href = siteUrl;
              }, 4000);
            }
            if (response.data == "Admin") {
              // login successful
              this.successMessage = "Login Sucessful, Redirecting";
              this.buttonValue =
                '<i class="mdi mdi-rotate-right mdi-spin"></i>';
              setTimeout(() => {
                window.location.href = siteUrl + "pages";
              }, 4000);
            }

            if (response.data == "Storekeeper") {
              // login successful
              this.successMessage = "Login Sucessful, Redirecting";
              this.buttonValue =
                '<i class="mdi mdi-rotate-right mdi-spin"></i>';
              setTimeout(() => {
                window.location.href = siteUrl + "pages/store";
              }, 4000);
            }

            if (response.data == 2) {
              // login failed
              this.errorMessage =
                "Your account is deactivated, for one or more reason, please contact the admin.";
              this.buttonState = false;
              this.buttonValue = "Sign In";
            }

            if (response.data == 3) {
              // login failed
              this.errorMessage = "Incorrect Credentials";
              setTimeout(() => {
                this.errorMessage = "";
              }, 6000);
              this.buttonState = false;
              this.buttonValue = "Sign In";
            }
          })
          .catch((error) => {
            this.buttonState = false;
            this.buttonValue = "Sign In";
            console.log(error);
          });
      },
      getUser(user) {
        this.user = user;
      },
      clearMessage() {
        // set all message to empty string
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
