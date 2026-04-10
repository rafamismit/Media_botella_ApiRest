<template>
    <ion-page>
        <ion-header>
            <ion-toolbar class="header-toolbar">
                <ion-buttons slot="start">
                    <ion-back-button default-href="/cart/my-cart"></ion-back-button>
                </ion-buttons>
                <ion-title>Registrar Pedido</ion-title>
                <ion-buttons slot="end">
                    <ion-menu-button></ion-menu-button>
                </ion-buttons>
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
                        <ion-card style="margin-bottom: 2px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 15px;">¿Dónde deseas que llevemos tus productos?</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <br>
                                <ion-input style="font-size: 17px;" v-model="delivery_address" class="custom-input" label="Dirección" label-placement="stacked" fill="outline"
                                shape="round" :clear-input="true" placeholder="Digita tu dirección"></ion-input>
                                <br>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="margin-bottom: 2px; margin-top: 30px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 15px;">Tu Información</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-label style="font-size: 17px;"><strong>Nombre: </strong>{{ user.name }}</ion-label><br>
                                <ion-label style="font-size: 17px;"><strong>Correo: </strong>{{ user.email }}</ion-label><br>
                                <ion-label style="font-size: 17px;"><strong>Telefono: </strong>{{ user.phone }}</ion-label><br><br>
                                <div style="display: flex; align-items: center;">
                                    <ion-checkbox v-model="isChecked"></ion-checkbox><ion-label style="margin-left: 8px;">Mis datos son correctos</ion-label>
                                </div>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="margin-bottom: 2px; margin-top: 30px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 15px;">Detalle del Pedido</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content v-for="producto in cartProducts">
                                <ion-row>
                                    <ion-col size="2">
                                        <ion-label style="font-size: 17px;">{{ producto.quantity }}</ion-label>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-label style="font-size: 17px;">{{ producto.product.name }}</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-label style="font-size: 17px;"><strong>${{ (producto.quantity * producto.purchasing.price).toFixed(2) }}</strong></ion-label>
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
            message="¡Orden registrada con éxito!"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"
            ></ion-alert>
            
        </ion-content>
        <ion-footer>
            <div class="buttons-container">
                <div class="total-div">
                    <ion-label style="font-size: 17px;"><strong>TOTAL: ${{ sum_total }}</strong></ion-label>
                </div>
                <div class="continue-div">
                    <ion-button  @click="registerOrder" class="continue-button" fill="clear">
                            FINALIZAR
                            <ion-icon aria-hidden="true" :icon="chevronForwardOutline"/>
                    </ion-button>
                </div>
            </div>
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
import { chevronForwardOutline } from 'ionicons/icons';
import { Cart } from '@/interfaces/Cart';
import { User } from '@/interfaces/User';
import UserService from '@/services/UserService';
import CartService from '@/services/CartService';
import OrderService from '@/services/OrderService';

// Instancias
const route = useRoute();
const router = useRouter();
const cartService = new CartService();
const userService = new UserService();
const orderService = new OrderService();

// Constantes a utilizar
const delivery_address = ref<string>('');
const showToast = ref(false);
const toastMessage = ref('');
const showAlert = ref(false);
const isChecked = ref(false);

const cartProducts = ref<Cart[]>([]);
const user = ref<User>({id:0, name:'', email:'', password:'', phone:'', id_role:0, created_at: ''})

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
    getUser();
});

// Obtener los productos del carrito
const index = async () => {

    const response = await cartService.index();

    if (response.length === 0) {

        cartProducts.value = response;
        
    } else {
        
        cartProducts.value = response;
    }
    
}

const getUser = async () => {

    user.value = await userService.getRoleUser();
}

const registerOrder = async () => {

    if (!delivery_address.value) {

        toastMessage.value = 'Digite la direccion de entrega';
        showToast.value = true;
        return;
    }

    if (!isChecked.value) {

        toastMessage.value = 'Valide su información personal';
        showToast.value = true;
        return;
    }

    const total = parseFloat(sum_total.value);

    const response = await orderService.register(total, delivery_address.value );

    if (response.message === 'success') {

        router.push({ path: '/home' })
        showAlert.value = true;
    }

}

// Metodo para sumar los subtotales
const sum_total = computed(() => {
    const sum = cartProducts.value.reduce((sum, producto) => {
        return sum + (producto.quantity * producto.purchasing.price);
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