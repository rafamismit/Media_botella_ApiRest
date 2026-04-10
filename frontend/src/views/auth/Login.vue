<template>
    <ion-page>
        <ion-content class="ion-padding">
            <ion-grid>
                <ion-row>
                    <ion-col>
                        <img src="/media-botella.png" alt="Logo" class="logo-image" />
                        <br />
                        <ion-input v-model="email"
                                label="Email"
                                label-placement="stacked"
                                fill="outline"
                                shape="round"
                                :clear-input="true"
                                placeholder="Email"
                                type="email"
                                class="custom-input">
                        </ion-input>
                        <br>
                        <ion-input v-model="password"
                                label="Contraseña"
                                label-placement="stacked"
                                fill="outline"
                                shape="round"
                                :clear-input="true"
                                placeholder="Contraseña"
                                type="password"
                                class="custom-input"></ion-input>
                        <br>
                        <ion-button shape="round" expand="block" @click="login()" class="login-button">
                        <ion-icon slot="start" :icon="logInOutline"></ion-icon>
                        Iniciar Sesion
                        </ion-button>
                        <div class="register">
                            <p>¿No tienes una cuenta? <a href="/register">Registrate</a></p>
                        </div>
                    </ion-col>
                </ion-row>

                <ion-toast
                position="bottom"
                :is-open="showToast"
                :message="toastMessage"
                duration="1500"
                :icon="personCircleOutline"
                @did-dismiss="showToast = false"
                ></ion-toast>
            </ion-grid>
        </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { globe, personCircleOutline } from 'ionicons/icons';
import { logInOutline } from 'ionicons/icons'
import { IonToast, IonPage, IonContent, IonGrid, IonRow, IonCol, 
    IonIcon, IonHeader, IonToolbar, IonTitle, IonButton, IonInput, 
    IonButtons } from '@ionic/vue'
import { ref } from 'vue';
import AuthService from '@/services/AuthService';
import { useRouter, onBeforeRouteLeave } from 'vue-router';

const authService = new AuthService();
const router = useRouter();

const email = ref('');
const password = ref('');

const showToast = ref(false);
const toastMessage = ref('');

const login = async() => {

    if (!email.value || !password.value) {

    toastMessage.value = 'Digite correo y contraseña';
    showToast.value = true;
    return;
    }

    try {

        const response = await authService.login(email.value, password.value);

        if (response.message === 'Acceso concedido') {

            router.push({ path: '/home' });
            toastMessage.value = '¡Bienvenido!';
            showToast.value = true;
        } else {

            toastMessage.value = 'Usuario o contraseña incorrectos';
            showToast.value = true;
        }

    } catch (error) {

        toastMessage.value = 'Error al intentar iniciar sesión';
        showToast.value = true;
        console.log(error);
    }
}

onBeforeRouteLeave(() => {
    email.value = '';
    password.value = '';
});

</script>

<style scoped>
ion-grid {
    margin-top: 100px;
}

.login-button{
  --background: #640b8d;
}

.custom-input {
    --highlight-color-focused:  #640b8d; 
    --border-color: grey; 
}

ion-toolbar {
    --background: #640b8d; 
    --color: white; 
}

.logo-image {
    max-width: 65%; 
    height: auto; 
    margin: 0 auto; 
    display: block; 
}

.register{
    text-align: center;
}
</style>