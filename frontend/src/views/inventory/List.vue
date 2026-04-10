<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/admin">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Inventario</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-button href="/purchase/register" fill="outline" color="success" style="margin-bottom: 20px;">
                Nueva Compra
            </ion-button>
            <ion-card>
                <ion-grid>
                    <ion-row>
                        <ion-col>
                            <ion-item v-for="compra in compras">
                                <ion-img :src="compra.product.img" style="width: 60px; height: 60px; margin-right: 15px; border-radius: 8px;"></ion-img>
                                <ion-label>
                                    <p><strong>Nombre:</strong> {{ compra.product.name }}</p>
                                    <p><strong>Precio:</strong> {{ compra.price }}</p>
                                    <p><strong>Stock:</strong> {{ compra.quantity }}</p>
                                    <p><strong>Tipo/Precio:</strong> {{ compra.type }}</p>
                                    <p><strong>Proveedor:</strong> {{ compra.supplier.name }}</p>
                                </ion-label>

                                <ion-buttons slots="end">
                                    <ion-button :href="`/purchase/edit/${compra.id}`" color="warning">
                                        <ion-icon slot="icon-only" :icon="createOutline"></ion-icon>
                                    </ion-button>
                                    <ion-button color="danger" @click="confirmDelete(compra.id)">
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
import ProductService from '@/services/ProductService';
import { onMounted, ref } from 'vue';
import { Inventory } from '@/interfaces/Inventory';
import InventoryService from '@/services/InventoryService';

// Instancias
const productService = new ProductService();
const inventoryService = new InventoryService();

// Listas de productos del inventario
const compras = ref<Inventory[]>([]);

// Mensajes
const showToast = ref(false);
const toastMessage = ref('');
const showAlert = ref(false);
const selectedId = ref<number>(0);

// Botones del Alert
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

        compras.value = await inventoryService.index();
        
    } catch (error) {

        console.log(error);
    }
}

const destroy = async(id: number) => {
    try {

        const response = await inventoryService.destroy(id);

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
        console.log(error);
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