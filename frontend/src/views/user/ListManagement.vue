<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/admin">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Usuarios</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-card>
                <ion-grid>
                    <ion-row>
                        <ion-col>
                            <ion-item v-for="user in users">
                                <ion-img src="/user.png" style="width: 60px; height: 60px; margin-right: 15px; border-radius: 8px;"></ion-img>
                                <ion-label>
                                    <p><strong>Nombre:</strong> {{ user.name }}</p>
                                    <p><strong>Usuario:</strong> {{ user.email }}</p>
                                    <p><strong>Teléfono:</strong> {{ user.phone }}</p>
                                </ion-label>
                            </ion-item>
                        </ion-col>
                    </ion-row>
                    <ion-row></ion-row>
                </ion-grid>
            </ion-card>

            <ion-toast
            :is-open="showToast"
            :message="toastMessage"
            duration="2000"
            @did-dismiss="showToast = false"
            ></ion-toast>

        </ion-content>

    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonHeader, IonToolbar, IonButtons, IonToast, IonTitle, IonContent, IonButton, 
    IonItem, IonCol, IonRow, IonGrid, IonCard, IonLabel, IonIcon, IonAlert, IonImg } from '@ionic/vue';
import { arrowBackOutline, createOutline, trashSharp } from 'ionicons/icons';
import { onMounted, ref } from 'vue';
import UserService from '@/services/UserService';
import { User } from '@/interfaces/User';

const userService = new UserService();
const showToast = ref(false);
const toastMessage = ref('');

const users = ref<User[]>([]);

onMounted(() => {
    index();
});

const index = async () => {

    users.value = await userService.index();
}

</script>

<style scoped>
ion-toolbar {
  --background: #640b8d; 
  --color: white; 
}

ion-card{
    margin: 0;
}
</style>