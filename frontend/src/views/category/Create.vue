<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/category/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Nueva Categoría</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                <ion-input v-model="name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                    shape="round" :clear-input="true" placeholder="Nombre de la categoria"></ion-input>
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
import CategoryService from '@/services/CategoryService';

const router = useRouter();
const categoryService = new CategoryService();

const name = ref('');

const showToast = ref(false);
const toastMessage = ref('');

const register = async() => {

    if (!name.value) {

        toastMessage.value = 'Digite el nombre';
        showToast.value = true;
        return;
    }

    const response = await categoryService.register(name.value);

    if (response.message != 'success') {

        toastMessage.value ='Error al crear la categoria';
        showToast.value = true;
        return;
    }

    toastMessage.value = 'Categoria creada exitosamente';
    showToast.value = true;

    router.push({ path: '/category/index' });
}
</script>

<style scoped>
ion-grid{
    margin-top: 150px;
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