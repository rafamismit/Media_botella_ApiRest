<template>
    <ion-page>
        <ion-header>
            <ion-toolbar class="header-toolbar">
                <ion-buttons slot="start">
                    <ion-back-button default-href="/order/management-list"></ion-back-button>
                </ion-buttons>
                <ion-title style="margin-right: 40px;">Detalle de Orden</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-content">
            <ion-grid>
                <ion-row style="padding-top: 10px;">
                    <ion-col 
                    size="12" 
                    style="
                    flex-direction: column;
                    align-items: center; 
                    justify-content: center; 
                    height: 100%;
                    width: 100%;"
                    >
                        <ion-card style="margin-bottom: 2px; margin-top: 30px; --background: white;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 18px;">Orden Nº: {{ idOrden }} </ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="margin-bottom: 2px; margin-top: 30px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 15px;">Detalle del Pedido</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content v-for="producto in productos">
                                <ion-row>
                                    <ion-col size="2">
                                        <ion-label style="font-size: 17px;">{{ producto.quantity }}</ion-label>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-label style="font-size: 17px;">{{ producto.product.name }}</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-label style="font-size: 17px;"><strong>${{ (producto.quantity * producto.unit_price).toFixed(2) }}</strong></ion-label>
                                    </ion-col>
                                </ion-row>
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
            message="No hay detalle de esta orden"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"
            ></ion-alert>
            
        </ion-content>
        <ion-footer>
            <ion-toolbar class="custom-footer">
                <ion-label style="font-size: 22px;">TOTAL: ${{ sum_total }}</ion-label>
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
import { useRoute, useRouter } from 'vue-router';
import { Cart } from '@/interfaces/Cart';
import { User } from '@/interfaces/User';
import UserService from '@/services/UserService';
import CartService from '@/services/CartService';
import OrderService from '@/services/OrderService';
import { Order } from '@/interfaces/Order';
import { OrderDetail } from '@/interfaces/OrderDetail';
import OrderDetailService from '@/services/OrderDetailService';

// Instancias
const route = useRoute();
const router = useRouter();
const orderDetailService = new OrderDetailService();
const cartService = new CartService();
const userService = new UserService();
const orderService = new OrderService();

// Constantes a utilizar
const showToast = ref(false);
const toastMessage = ref('');
const showAlert = ref(false); 

const productos = ref<OrderDetail[]>([]);
const idOrden = ref<number>(0);

// Boton del alert
const alertButtons = [
    {
        text: 'OK',
        role: 'cancel',
        handler: () => { showAlert.value = false; }
    }
]

onMounted(() => {
    loadOrderList();
});

// Metodo para obtener la lista de productos
const loadOrderList = async () => {

    // Obtenemos el ID de la ruta
    const id = route.params.id as string;

    const response = await orderDetailService.detailProducts(id);

    if (response.length === 0) {

        productos.value = response;
        showAlert.value = true;
    
    } else {

        idOrden.value = parseFloat(id);
        productos.value = response;
        
    }


    
}

// Metodo para sumar los subtotales
const sum_total = computed(() => {
    const sum = productos.value.reduce((sum, producto) => {
        return sum + (producto.quantity * producto.unit_price);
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
    text-align: center;
}

.custom-footer{
    --background: #640b8d; 
    --color: white; 
    text-align: center;
    height: 100px;
    align-items: center;
    display: flex;
    align-items: center;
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

/** ESTILOS DEL IMPUT DE DIRECCION */
.custom-input {
    --highlight-color-focused:  #640b8d; 
    --border-color: grey; 
}
</style>