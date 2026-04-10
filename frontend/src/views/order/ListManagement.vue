<template>
    <ion-page>
        <ion-header>
            <ion-toolbar class="header-toolbar">
                <ion-buttons slot="start">
                    <ion-back-button default-href="/admin"></ion-back-button>
                </ion-buttons>
                <ion-title>Ordenes</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-content">
            <ion-grid>
                <ion-row>
                    <ion-col 
                    size="12" 
                    style="
                    flex-direction: column;
                    align-items: center; 
                    justify-content: center; 
                    height: 100%;
                    width: 100%;"
                    >
                        <ion-card style="margin-bottom: 2px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 17px;">Listas para Entregar</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-list style="background: white;">
                                    <ion-item v-for="orden in ordenes.filter(b => b.status === 'pendiente')" :key="orden.id"  style="width: 100%; --background: white;">
                                        <ion-grid>
                                            <ion-row>
                                                <ion-col size="9" style="display: flex; flex-direction: column; justify-content: center;">
                                                    <ion-label style="font-size: 15px;"><strong>Orden Nº: </strong>{{ orden.id }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>A nombre de: </strong>{{ orden.user.name }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Teléfono: </strong>{{ orden.user.phone }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Correo: </strong>{{ orden.user.email }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Dirección: </strong>{{ orden.delivery_address }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Fecha: </strong>{{ orden.created_at }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Total: </strong>${{ orden.total }}</ion-label>
                                                </ion-col>
                                                <ion-col size="3" style="display: flex; justify-content: center; align-items: center;">
                                                    <ion-button :href="`/order/detail-management/${orden.id}`" expand="block" style="--background: white; --color: #640b8d;">
                                                        Ver Detalle
                                                    </ion-button>
                                                </ion-col>
                                                
                                            </ion-row>
                                            <ion-row>
                                                <ion-col size="12" style="display: flex; justify-content: center;">
                                                    <ion-button @click="completedOrder(orden.id)" style="--background: #006400; --color: white;">
                                                        ENTREGADA
                                                    </ion-button>
                                                    <ion-button @click="failOrder(orden.id)" style="--background: #8B0000; --color: white; padding-left: 20px;">
                                                        NO ENTREGADA
                                                    </ion-button>
                                                </ion-col>
                                            </ion-row>
                                        </ion-grid>
                                    </ion-item>
                                </ion-list>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="margin-bottom: 2px; margin-top: 30px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 17px;">No Entregadas</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-list style="background: white;">
                                    <ion-item v-for="orden in ordenes.filter(b => b.status === 'no entregada')" :key="orden.id" style="width: 100%; --background: white;">
                                        <ion-grid>
                                            <ion-row>
                                                <ion-col size="9" style="display: flex; flex-direction: column; justify-content: center;">
                                                    <ion-label style="font-size: 15px;"><strong>Orden Nº: </strong>{{ orden.id }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>A nombre de: </strong>{{ orden.user.name }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Fecha: </strong>{{ orden.created_at }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Total: </strong>${{ orden.total }}</ion-label>
                                                </ion-col>
                                                <ion-col size="3" style="display: flex; justify-content: center; align-items: center;">
                                                    <ion-button :href="`/order/detail-management/${orden.id}`" expand="block" style="--background: white; --color: #640b8d;">
                                                        Ver Detalle
                                                    </ion-button>
                                                </ion-col>
                                            </ion-row>
                                        </ion-grid>
                                    </ion-item>
                                </ion-list>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
            </ion-grid>
            
            <ion-toast
            :is-open="showToast"
            :message="toastMessage"
            duration="2000"
            @did-dismiss="showToast = false"
            ></ion-toast>

            <ion-alert 
            :is-open="showAlert"
            header="Información"
            message="Aun no hay ordenes hechas"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"
            ></ion-alert>
            
        </ion-content>
        
    </ion-page>
</template>
<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonIcon, IonButtons, IonToolbar, 
    IonHeader, IonRadio, IonItem, IonFooter, IonModal, IonLabel, IonToast,
    IonGrid, IonRow, IonCol, IonImg, IonCardTitle,  IonButton, IonList, IonTitle, IonAlert, 
    IonBackButton, IonMenuButton, IonInput, IonCheckbox
} from '@ionic/vue';
import { ref, onMounted } from 'vue';
import { chevronForwardOutline } from 'ionicons/icons';
import OrderService from '@/services/OrderService';
import { Order } from '@/interfaces/Order';
import { NumericLiteral } from 'typescript';

// Instancias
const orderService = new OrderService();

// Constantes a utilizar
const showAlert = ref(false);
const toastMessage = ref('');
const showToast = ref(false);

const ordenes = ref<Order[]>([]);
const status = ref<string>('');

// Boton del alert
const alertButtons = [
    {
        text: 'OK',
        role: 'cancel',
        handler: () => { showAlert.value = false; }
    }
]

onMounted(() => {
    index();
})

// Obtener todas las ordenes
const index = async () => {

    const response = await orderService.index();

    if (response.length === 0) {
        
        ordenes.value = response;
        showAlert.value = true;

    } else {

        ordenes.value = response.map(order => ({
            ...order,
            created_at: formatDate(order.created_at) 
        }));
    }
}

// Metodo para marcar la orden como entregada
const completedOrder = async (id:number) => {

    status.value = 'entregada';

    const response = await orderService.update(id, status.value);

    if (response.message != 'success') {

        toastMessage.value = 'Error al actualizar la orden';
        showToast.value = true;

        return;
    }

    toastMessage.value = 'Orden marcada como entregada';
    showToast.value = true;

    index();
}

// Metodo para marcar la orden como no entregada
const failOrder = async (id:number) => {

    status.value = 'no entregada';

    const response = await orderService.update(id, status.value);

    if (response.message != 'success') {

        toastMessage.value = 'Error al actualizar la orden';
        showToast.value = true;

        return;
    }

    toastMessage.value = 'Orden marcada como no entregada';
    showToast.value = true;

    index();
}

// Función para formatear la fecha
function formatDate(dateString: string): string {
    const date = new Date(dateString);
    return date.toLocaleString('es-ES', {  
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    });
}
</script>
<style scoped>
/*ESTILOS DE LA PAGINA EN GENERAL*/
.custom-content{
    background-color: #F8F8FF;
    --ion-background-color: #F8F8FF;
    padding: auto;
    margin: auto;
}

.header-toolbar {
    --background: #640b8d; 
    --color: white; 
}


/*ESTILOS DEL FOOTER CON BOTONES*/
.buttons-container {
  display: flex;
  justify-content: space-between; 
  align-items: center;
  height: 55px;
  background-color: #640b8d; 
  color: white;
  box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
}

.total-div {
  flex: 1; 
  text-align: left;
  margin-left: 16px;
  --background-color: #640b8d;
}

.continue-div{
    flex: 0;
  --background-color: #640b8d; 
  --color: white;
}

.continue-button{
    margin-left: 10px;
    --background: transparent;
    color: white;
    font-size: 15px;
    text-align: right;
    padding-left: 40px;
    padding-right: 0px;
    margin-right: 0;
    margin-left: 10px;
}

:root {
    --my-custom-color: #640b8d;
}

</style>