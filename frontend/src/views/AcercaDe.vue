<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/home"></ion-back-button>
                </ion-buttons>
                <ion-title>Acerca de 1/2 Botella</ion-title>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
                <ion-row>
                    <ion-col size="12" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center;">
                        <img src="/media-botella.png" alt="Logo" class="logo-image" />
                        <div>
                            <ion-label style="font-size: 22px;">
                                1/2 Botella para Android
                            </ion-label>
                            <br>
                            <ion-label style="font-size: 17px;">v. 1.0</ion-label>
                        </div>
                        <br>
                        <div style="padding-bottom: 20px;">
                            <ion-label style="font-size: 15px; color: gray;">
                                Copyright&reg; 2023-2024 
                                <br>1/2 Botella SA de CV
                            </ion-label>
                        </div>
                    </ion-col>
                </ion-row>
                <div style="height: 1px; width: 100%; background-color: #ccc; margin: 16px 0;"></div>
                <ion-row>
                    <ion-col size="12">
                        <ion-item lines="none" router-link="/vision-mision">
                            <ion-label>
                                Misión y Visión
                            </ion-label>
                        </ion-item>
                        <ion-item lines="none" router-link="/terminos">
                            Términos y Condiciones
                        </ion-item>
                    </ion-col>
                </ion-row>
                <div style="height: 1px; width: 100%; background-color: #ccc; margin: 16px 0;"></div>
            </ion-grid>
        </ion-content>

        <ion-footer>
            <ion-toolbar class="footer">

            </ion-toolbar>
        </ion-footer>
    </ion-page>
</template>

<script setup lang="ts">
import { globe, personCircleOutline } from 'ionicons/icons';
import { logInOutline } from 'ionicons/icons'
import { IonToast, IonPage, IonContent, IonGrid, IonRow, IonCol, 
    IonIcon, IonHeader, IonToolbar, IonTitle, IonButton, IonBackButton, 
    IonButtons, IonItem, IonFooter, IonLabel } from '@ionic/vue'
import { ref } from 'vue';
import AuthService from '@/services/AuthService';
import { useRouter, onBeforeRouteLeave } from 'vue-router';

const authService = new AuthService();
const router = useRouter();



</script>

<style scoped>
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

.footer{
    --background: #640b8d; 
    --color: white; 
}
</style>