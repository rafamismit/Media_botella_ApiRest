<template>
    <ion-page>
        
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start" class="ion-align-items-center">
                    <ion-button href="/admin">
                        <ion-icon slot="icon-only" :icon="arrowBackOutline"></ion-icon>
                    </ion-button>
                    <ion-title>Proveedores</ion-title>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>

        <ion-content class="ion-padding">
            <ion-button href="/supplier/register" fill="outline" color="success" style="margin-bottom: 20px;">
                Nuevo
            </ion-button>
            <ion-card>
                <ion-grid>
                    <ion-row>
                        <ion-col>
                            <ion-item v-for="proveedor in proveedores">
                                <ion-label>
                                    <p><strong>Nombre:</strong> {{ proveedor.name }}</p>
                                    <p><strong>Direccion:</strong> {{ proveedor.address }}</p>
                                    <p><strong>Telefono:</strong> {{ proveedor.phone }}</p>
                                </ion-label>

                                <ion-buttons slots="end">
                                    <ion-button :href="`/supplier/edit/${proveedor.id}`" color="warning">
                                        <ion-icon slot="icon-only" :icon="createOutline"></ion-icon>
                                    </ion-button>
                                    <ion-button color="danger" @click="confirmDelete(proveedor.id)">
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
    IonItem, IonCol, IonRow, IonGrid, IonCard, IonLabel, IonIcon, IonAlert } from '@ionic/vue';
import { arrowBackOutline, createOutline, trashSharp } from 'ionicons/icons';
import { Supplier } from '@/interfaces/Supplier';
import SupplierService from '@/services/SupplierService';
import { onMounted, ref } from 'vue';

const supplierService = new SupplierService();

const proveedores = ref<Supplier[]>([]);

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
        handler: () => { destroy(selectedId.value) }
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
    
        proveedores.value = await supplierService.index();
}

const destroy = async(id:number) => {
   
    const response = await supplierService.destroy(id);

    if (response.message != 'success') {

        toastMessage.value = 'Error al eliminar el registro';
        showToast.value = true;
        return;
    } 

    toastMessage.value = 'Registro eliminado exitosamente';
    showToast.value = true;

    index();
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