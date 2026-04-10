<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/admin">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Productos</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-button href="/product/register" fill="outline" color="success" style="margin-bottom: 20px;">
                Nuevo
            </ion-button>
            <ion-card>
                <ion-grid>
                    <ion-row>
                        <ion-col>
                            <ion-item v-for="producto in productos">
                                <ion-img :src="producto.img" style="width: 60px; height: 60px; margin-right: 15px; border-radius: 8px;"></ion-img>
                                <ion-label>
                                    <p><strong>Nombre:</strong> {{ producto.name }}</p>
                                    <p><strong>SKU:</strong> {{ producto.code }}</p>
                                    <p><strong>Descripcion:</strong> {{ producto.description }}</p>
                                    <p><strong>Categoria:</strong> {{ producto.category.name }}</p>
                                </ion-label>

                                <ion-buttons slots="end">
                                    <ion-button :href="`/product/edit/${producto.id}`" color="warning">
                                        <ion-icon slot="icon-only" :icon="createOutline"></ion-icon>
                                    </ion-button>
                                    <ion-button color="danger" @click="confirmDelete(producto.id)">
                                        <ion-icon slot="icon-only" :icon="trashSharp"></ion-icon>
                                    </ion-button>
                                </ion-buttons>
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

            <ion-alert 
            :is-open="showAlert"
            header="Confirmación"
            message="¿Estás seguro de que deseas eliminar este registro?"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            ></ion-alert>
        </ion-content>

    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonHeader, IonToolbar, IonButtons, IonToast, IonTitle, IonContent, IonButton, 
    IonItem, IonCol, IonRow, IonGrid, IonCard, IonLabel, IonIcon, IonAlert, IonImg } from '@ionic/vue';
import { arrowBackOutline, createOutline, trashSharp } from 'ionicons/icons';
import { Product } from '@/interfaces/Product';
import ProductService from '@/services/ProductService';
import { onMounted, ref } from 'vue';

const productService = new ProductService();

const productos = ref<Product[]>([]);

const showToast = ref(false);
const toastMessage = ref('');
const showAlert = ref(false);
const selectedId = ref<number>(0);

const alertButtons = [
    {
        text: 'Cancelar',
        role: 'cancel',
        handler: () => { showAlert.value = false; }
    },
    {
        text: 'Eliminar',
        handler: () => { destroy(selectedId.value); }
    }
]

onMounted(() => {
    index();
});

const confirmDelete = (id: number) => {
    selectedId.value = id;
    showAlert.value = true
}

const index = async() => {
    try {

        productos.value = await productService.index();
        
    } catch (error) {

        console.log(error);
    }
}

const destroy = async(id: number) => {
    try {

        const response = await productService.destroy(id);

        if (response.message === 'success') {
             
            toastMessage.value = 'Registro eliminado exitosamente';
            showToast.value = true;
            
            index();
        } else {

            toastMessage.value = 'Error al eliminar el registro';
            showToast.value = true;
        }

    } catch (error) {

        toastMessage.value = 'Error al eliminar el registro';
        showToast.value = true;
    }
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