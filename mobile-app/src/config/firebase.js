import { initializeApp } from 'firebase/app';
import { getAuth } from 'firebase/auth';
import { getFirestore } from 'firebase/firestore';

// Replace with your Firebase project configuration
const firebaseConfig = {
  apiKey: "AIzaSyC2CxaJnU4Wlo4Io7oUVdMsuS7uN1ei45U",
  authDomain: "job-app-a6d27.firebaseapp.com",
  projectId: "job-app-a6d27",
  storageBucket: "job-app-a6d27.firebasestorage.app",
  messagingSenderId: "598210428210",
  appId: "1:598210428210:web:c3eaeac0ad0563f944eb2b",
  measurementId: "G-BF8G1P1HE8"
};

const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);
export const db = getFirestore(app);
