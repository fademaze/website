<!-- Inert until Analytics consent is given; consent.js turns this into a module script. -->
<script type="text/plain" data-consent-category="analytics">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyAVyEyz64Ow0DDd6YFJ1m1aZ9dluwQawSw",
    authDomain: "fademaze-website.firebaseapp.com",
    projectId: "fademaze-website",
    storageBucket: "fademaze-website.firebasestorage.app",
    messagingSenderId: "858217105356",
    appId: "1:858217105356:web:77d62fe80bac0106617f69",
    measurementId: "G-C5J166WKM5"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>