// site url
var siteUrl = document.getElementById('siteUrl').value;

// allow Vue to use Vuelidate and Validators
Vue.use(window.vuelidate.default)
const { required, email, minLength, sameAs } = window.validators

// amount filter
Vue.filter('currency', function (value) {
  return '₦' + parseFloat(value).toFixed(2);
});

// check if ID exist
if (document.getElementById('search')) {
  const search = new Vue({
    
  })
}