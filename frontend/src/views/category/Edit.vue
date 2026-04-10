<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/category/index">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Editar Categoría</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-grid>
            <ion-row>
                <ion-col>
                <ion-input v-model="category.name" class="custom-input" label="Nombre" label-placement="stacked" fill="outline"
                    shape="round" :clear-input="true" placeholder="Nombre de la categoria"></ion-input>
                <br>
                <ion-button shape="round" class="custom-button" expand="block" @click="update">
                    <ion-icon slot="start" :icon="createOutline"></ion-icon>
                    Guardar Cambios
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
import { arrowBackOutline, createOutline, pushOutline } from 'ionicons/icons';
import { ref, onMounted } from 'vue';

import { useRouter, useRoute } from 'vue-router';
import CategoryService from '@/services/CategoryService';
import { Category } from '@/interfaces/Category';

const router = useRouter();
const route = useRoute();
const categoryService = new CategoryService();

const category = ref<Category>({id: 0, name: ''});

const showToast = ref(false);
const toastMessage = ref('');

onMounted(() => {
    cargarCategory();
})

const cargarCategory = async() => {

    const id = route.params.id as string;
    category.value = await categoryService.findCategory(id);
}

const update = async() => {
    if (!category.value) {

        toastMessage.value = 'Digite el nombre';
        showToast.value = true;
        return;
    }

    const response = await categoryService.update(category.value);

    if (response.message != 'success') {

        toastMessage.value ='Error al actualizar la categoria';
        showToast.value = true;
        return;
    } 

    toastMessage.value = 'Categoria actualizada exitosamente';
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