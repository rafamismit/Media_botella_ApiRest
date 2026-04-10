<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/supplier/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Nuevo Proveedor</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                <ion-input v-model="name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                    shape="round" :clear-input="true" placeholder="Nombre" type="text"></ion-input>
                <br>
                <ion-input v-model="address" class="custom-input" label="Dirección" label-placement="stacked" fill="outline"
                    shape="round" :clear-input="true" placeholder="Dirección" type="text"></ion-input>
                <br>
                <ion-input v-model="phone" class="custom-input" label="Teléfono" label-placement="stacked" fill="outline"
                    shape="round" :clear-input="true" placeholder="Teléfono" type="text"></ion-input>
                <br>
                <ion-button shape="round" class="custom-button" expand="block" @click="register">
                    <ion-icon slot="start" :icon="pushOutline"></ion-icon>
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
import { IonPage, IonHeader, IonToolbar, IonButtons, IonBackButton, IonTitle, IonContent, IonToast,
    IonGrid, IonRow, IonCol, IonInput, IonButton, IonIcon,
 } from '@ionic/vue';
import { arrowBackOutline, pushOutline } from 'ionicons/icons';
import { ref } from 'vue';

import { useRouter } from 'vue-router';
import SupplierService from '@/services/SupplierService';

const router = useRouter();
const supplierService = new SupplierService();

const name = ref('');
const address = ref('');
const phone = ref('');
 
const showToast = ref(false);
const toastMessage = ref('');

const register = async() => {

    if(!name.value || !address.value || !phone.value) {
        
        toastMessage.value = 'Todos los campos son obligatorios';
        showToast.value = true;
        return;
    }

    const response = await supplierService.register(name.value, address.value, phone.value);

    if (response.message != 'success') {

        toastMessage.value = 'Error al registrar proveedor';
        showToast.value = true;
        return;
    } 

    toastMessage.value = 'Proveedor registrado con exito';
    showToast.value = true;

    router.push({ path: '/supplier/index' });
}

</script>

<style scoped>
ion-grid{
    margin-top: 100px;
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
</style>