<template>
    <ion-page>
      <ion-header>
        <ion-toolbar>
          <ion-buttons slot="start">
              <ion-back-button default-href="/"></ion-back-button>
          </ion-buttons>
          <ion-title style="margin-left: 60px;">Nuevo Usuario</ion-title>
        </ion-toolbar>
      </ion-header>
      <ion-content class="ion-padding">
        <ion-grid>
          <ion-row style="padding-top: 80px;">
            <ion-col>
              <ion-input v-model="name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                shape="round" :clear-input="true" placeholder="Nombre Completo"></ion-input>
              <br>
              <ion-input v-model="email" class="custom-input" label="Email" label-placement="stacked" fill="outline"
                shape="round" :clear-input="true" placeholder="Email"></ion-input>
              <br>
              <ion-input v-model="password" class="custom-input" label="Contraseña" label-placement="stacked" fill="outline" shape="round"
                :clear-input="true" placeholder="Contraseña"></ion-input>
              <br>
              <ion-input v-model="phone" class="custom-input" label="Telefono" label-placement="stacked" fill="outline"
                shape="round" :clear-input="true" placeholder="0000-0000"></ion-input>
              <br>
              <div style="display: flex; align-items: center;">
                  <ion-checkbox v-model="isChecked1" style="margin-left: 15px;"></ion-checkbox><ion-label style="margin-left: 8px;">Soy mayor de 18 años</ion-label>
              </div>
              <br>
              <div style="display: flex; align-items: center;">
                  <ion-checkbox v-model="isChecked2" style="margin-left: 15px;"></ion-checkbox><ion-label style="margin-left: 8px;">Acepto los <a href="/terminos">términos y condiciones</a></ion-label>
              </div>
              <br>
              <ion-button shape="round" class="custom-button" expand="block" @click="register()">
                <ion-icon slot="start" :icon="personAddOutline"></ion-icon>
                Registrar
              </ion-button>
            </ion-col>
          </ion-row>

          <ion-toast
          :is-open="showToast"
          :message="toastMessage"
          duration="2000"
          @did-dismiss="showToast = false"
          ></ion-toast>
        </ion-grid>
      </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { personAddOutline } from 'ionicons/icons'
import { IonToast, IonPage, IonContent, IonGrid, IonRow, IonCol, IonIcon, IonHeader, IonToolbar, 
    IonTitle, IonButton, IonInput, IonButtons, IonBackButton, IonCheckbox, IonLabel} from '@ionic/vue'
import { ref, Ref } from 'vue';
import AuthService from '@/services/AuthService';
import { useRouter, onBeforeRouteLeave } from 'vue-router';

const router = useRouter();
const authService = new AuthService();

const name = ref('');
const email = ref('');
const password = ref('');
const phone = ref('');

const showToast = ref(false);
const toastMessage = ref('');
const isChecked1 = ref(false);
const isChecked2 = ref(false);

const register = async() => {

  if (!isChecked1.value || !isChecked2.value) {

    toastMessage.value = 'Debe de ser mayor de 18 años y aceptar los terminos y condiciones';
    showToast.value = true;

    return;
  }
  
  if (!name.value || !email.value || !password.value || !phone.value) {

      toastMessage.value = 'Todos los campos son obligatorios';
      showToast.value = true;
      
      return;
  }

  try {

      const response = await authService.register(name.value, email.value, password.value, phone.value);
      console.log(response);
      if (response.message === 'Usuario registrado con exito') {
      
          toastMessage.value = 'Usuario creado con exito ¡Bienvenido!';
          showToast.value = true;

          router.push({ path: '/home' });

      } else {

          toastMessage.value = response.message;
          showToast.value = true;
      }

  } catch (error) {

          toastMessage.value = 'Error al registrar el usuario';
          showToast.value = true;
          console.log(error);
  }
}

onBeforeRouteLeave(() => {
    name.value = '';
    email.value = '';
    password.value = '';
    phone.value = '';
})
</script>

<style scoped>
ion-grid {
    margin-top: 50px;
}

ion-toolbar {
    --background: #640b8d; 
    --color: white; 
}

.custom-input {
    --highlight-color-focused:  #640b8d; 
    --border-color: grey; 
}

.custom-button{
  --background: #640b8d;
}

.strong-text {
    text-align: center;
    margin-bottom: 1em; 
    font-size: 1.3em; 
}
</style>