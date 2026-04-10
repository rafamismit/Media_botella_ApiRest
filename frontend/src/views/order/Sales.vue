<template>
    <ion-page>
        <ion-header>
            <ion-toolbar class="header-toolbar">
                <ion-buttons slot="start">
                    <ion-back-button default-href="/admin"></ion-back-button>
                </ion-buttons>
                <ion-title>Ventas</ion-title>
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
                        <ion-card style="margin-bottom: 2px; margin-top: 30px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 17px;">Historial de Ventas</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-list style="background: white;">
                                    <ion-item v-for="orden in ordenes.filter(b => b.status === 'entregada')" :key="orden.id" style="width: 100%; --background: white;">
                                        <ion-grid>
                                            <ion-row>
                                                <ion-col size="9" style="display: flex; flex-direction: column; justify-content: center;">
                                                    <ion-label style="font-size: 15px;"><strong>Orden Nº: </strong>{{ orden.id }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Fecha: </strong>{{ orden.updated_at }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Total: </strong>${{ orden.total }}</ion-label>
                                                    <ion-label style="font-size: 15px;"><strong>Usuario: </strong>{{ orden.user.email }}</ion-label>
                                                </ion-col>
                                                <ion-col size="3" style="display: flex; justify-content: center; align-items: center;">
                                                    <ion-button :href="`/order/detail-sales/${orden.id}`" expand="block" style="--background: #640b8d; --color: white;">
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
            message="No tienes historial de ordenes. ¡Haz una orden ahora!"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"
            ></ion-alert>
            
        </ion-content>
        
        <ion-footer>
            <ion-toolbar class="footer-toolbar">
                <div>
                    <ion-label style="font-size: 20px;">TOTAL: ${{ total }}</ion-label>
                </div>
            </ion-toolbar>
        </ion-footer>
    </ion-page>
</template>
<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonIcon, IonButtons, IonToolbar, 
    IonHeader, IonRadio, IonItem, IonFooter, IonModal, IonLabel, IonToast,
    IonGrid, IonRow, IonCol, IonImg, IonCardTitle,  IonButton, IonList, IonTitle, IonAlert, 
    IonBackButton, IonMenuButton, IonInput, IonCheckbox
} from '@ionic/vue';
import { ref, onMounted, computed } from 'vue';
import OrderService from '@/services/OrderService';
import { Order } from '@/interfaces/Order';

// Instancias
const orderService = new OrderService();

// Constantes a utilizar
const showAlert = ref(false);
const toastMessage = ref('');
const showToast = ref(false);

const ordenes = ref<Order[]>([]);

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

const index = async () => {

    const response = await orderService.index()

    if (response.length === 0) {
        
        ordenes.value = response;
        showAlert.value = true;

    } else {

        ordenes.value = response.map(order => ({
            ...order,
            updated_at: formatDate(order.created_at) 
        }));
    }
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

// Metodo para sumar los totales de las ventas
const total = computed(() => {
    const sum = ordenes.value.reduce((sum, orden) => {
        return sum + (orden.status === 'entregada' ? Number(orden.total) : 0);
    }, 0);
    return sum.toFixed(2); 
});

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

.footer-toolbar{
    --background: #640b8d; 
    --color: white; 
    text-align: center;
    height: 70px;
    display: flex;
    align-items: center;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
}
</style>