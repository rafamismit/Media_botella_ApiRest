<template>
    <ion-page>
        <ion-header>
            <ion-toolbar class="header-toolbar">
                <ion-title>Carrito</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="ion-padding custom-content">
            <ion-grid>
                <ion-card class="custom-card" v-for="producto in cartProducts">
                    <ion-card-content class="custom-card-content">
                        <ion-row>
                            <ion-col size="3">
                                <ion-img :src="producto.product.img"></ion-img>
                            </ion-col>
                            <ion-col size="6">
                                <ion-card-title style="font-size: 17px;"><strong>{{ producto.product.name }}</strong></ion-card-title>
                                <ion-card-title style="font-size: 16px;">{{ producto.product.category.name }}</ion-card-title>
                                <ion-card-title style="font-size: 17px;"><strong>${{ producto.purchasing.price }}</strong> Unidad</ion-card-title>
                                <ion-card-title style="font-size: 17px;"><strong>x{{ producto.quantity }}</strong> Articulos</ion-card-title>
                                <ion-card-title style="font-size: 17px;">Subtotal: <strong style="color: red;">${{ (producto.quantity * producto.purchasing.price).toFixed(2) }}</strong></ion-card-title>
                            </ion-col>
                            <ion-col size="3">
                                <div style="align-items: center; justify-content: center; height: 100%;">
                                    <ion-buttons class="button-group">
                                        <ion-button fill="outline" @click="openQuantityModal(producto.purchasing.id)">
                                            <ion-label>{{ producto.quantity }}</ion-label>
                                            <ion-icon style="font-size: 10px;" slot="end" :icon="caretDownOutline"></ion-icon>
                                        </ion-button>
                                        <ion-button @click="destroy(producto.purchasing.id)">
                                            <ion-icon slot="icon-only" :icon="trashSharp"></ion-icon>
                                        </ion-button>
                                    </ion-buttons>
                                </div>
                            </ion-col>
                        </ion-row>
                    </ion-card-content>
                </ion-card>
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
            message="No tienes productos agregados"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"></ion-alert>

            <!-- Modal para seleccionar cantidad de productos -->
            <ion-modal 
            :is-open="isModalOpen"
            @will-dismiss="closeModal"
            class="custom-modal" 
            >
                <ion-list scroll-y="true" class="modal-content">
                    <ion-item v-for="num in quantityOptions" :key="num" button @click="selectQuantity(num)">
                        <ion-label style="padding-left: 20px; font-size: 15px;">{{ num }}</ion-label>
                        <ion-radio style="padding-right: 12px;" label-placement="end"></ion-radio>
                    </ion-item>
                </ion-list>
            </ion-modal>

        </ion-content>
        <ion-footer>
            <ion-item class="footer-button-back" href="/shop/all-products">
                <ion-label><strong>BUSCAR MAS PRODUCTOS</strong></ion-label>
            </ion-item>
            <div class="buttons-container">
                <div class="total-div">
                    <ion-label style="font-size: 17px;"><strong>TOTAL: ${{ total }}</strong></ion-label>
                </div>
                <div class="continue-div">
                    <ion-button  href="/order/register" class="continue-button" fill="clear">
                            CONTINUAR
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
    IonGrid, IonRow, IonCol, IonImg, IonCardTitle,  IonButton, IonList, IonTitle, IonAlert
} from '@ionic/vue';
import { ref, onMounted, computed } from 'vue';
import CartService from '@/services/CartService';
import { caretDownOutline, chevronForwardOutline, trashSharp,} from 'ionicons/icons';
import { Cart } from '@/interfaces/Cart';


// Instancias
const cartService = new CartService();

const showToast = ref(false);
const toastMessage = ref('');
const showAlert = ref(false);

const cartProducts = ref<Cart[]>([]);

const isModalOpen = ref(false);
const selectedProductId = ref<number>(0);
const selectedPurchasingId = ref<number>(0); 

const alertButtons = [
    {
        text: 'OK',
        role: 'cancel',
        handler: () => { showAlert.value = false; }
    }
]

// Opciones de numeros
const quantityOptions = Array.from({ length: 25 }, (_, i) => i + 1);

onMounted(() => {
    index();
});

const index = async () => {

    const response = await cartService.index();

    if (response.length === 0) {

        cartProducts.value = response;
        showAlert.value = true;
    } else {
        
        cartProducts.value = response;
        
    }
    
}

// Metodo para sumar los subtotales
const total = computed(() => {
    const sum = cartProducts.value.reduce((sum, producto) => {
        return sum + (producto.quantity * producto.purchasing.price);
    }, 0);
    return sum.toFixed(2); 
});

// Función para abrir el modal y guardar el ID del producto
const openQuantityModal = (purchasingId: number) => {
    selectedPurchasingId.value = purchasingId;
    isModalOpen.value = true;
};

// Función para cerrar el modal
const closeModal = () => {
    isModalOpen.value = false;
    selectedPurchasingId.value = 0;
};

// Metodo que recibe la cantidad seleccionada y la envia al metodo update.
const selectQuantity = (quantity: number) => {
    if (selectedProductId.value !== null) {
        updateProductQuantity(quantity, selectedPurchasingId.value);
    }

    closeModal();
};

const updateProductQuantity = async(quantity:number, id_purchasing:number) => {

    const response = await cartService.update(quantity, id_purchasing);

    index();

    if (response.message != 'success') {

        toastMessage.value = 'Error al actualizar el carrito';
        showToast.value = true;

        return;
    }
}

const destroy = async (id: number) => {

    const response = await cartService.destroy(id);

    if(response.message != 'success') {

        toastMessage.value = 'Error al eliminar el producto';
        showToast.value = true;

        return;
    }

    index();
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
    text-align: center;
}


/*ESTILOS DE LAS CARD DE PRODUCTOS*/
.custom-card{
    margin: 0;
    padding: 0;
    background-color: white;
}

.custom-card-content{
    margin: 0;
}

.button-group {
    display: flex;
    flex-direction: column;
    align-items: center; /* Centra los botones horizontalmente */
    justify-content: center; /* Centra los botones verticalmente */
    height: 100%;
}

.button-quantity{
    display: flex;
    flex-direction: row;
}

/*ESTILOS DE LOS BOTONES BUSCAR Y CONTINUAR*/
.footer-button-back{
    --background: white;
    color: #640b8d;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.buttons-container {
  display: flex;
  justify-content: space-between; 
  align-items: center;
  height: 55px;
  background-color: #640b8d; 
  color: white;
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

.custom-modal {
    --max-width: 200px; /* Anchura máxima */
    --max-height: 550px; /* Altura máxima */
    margin: auto;
}

.modal-content {
    max-height: 550px; /* Limita la altura del contenido */
    overflow-y: auto; /* Habilita el desplazamiento vertical */
}
</style>