<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/shop/all-products"></ion-back-button>
                </ion-buttons>
                <ion-buttons slot="end">
                    <ion-menu-button></ion-menu-button>
                </ion-buttons>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-background">
            <ion-grid>
                <div>
                    <ion-card class="custom-card">
                        <ion-card-content class="custom-card-content">
                            <ion-item style="text-align: center; --background: white;" lines="none">
                                    <ion-img :src="producto.product.img" style="width: 100%; height: 250px;"></ion-img>
                            </ion-item>
                            <ion-item style="text-align: center; --background: white;">
                                <ion-col size="12">
                                    <ion-card-title style="font-size: 25px;"><strong>{{ producto.product.name }}</strong></ion-card-title>
                                    <ion-card-subtitle style="font-size: 18px;"><strong>{{ producto.product.category.name }}</strong></ion-card-subtitle>
                                    <ion-card-subtitle style="font-size: 16px;">{{ producto.product.description }}</ion-card-subtitle>
                                </ion-col>
                            </ion-item>
                            <ion-item class="custom-item" lines="none">
                                <ion-col size="7">
                                    <ion-card-subtitle>Unidad, IVA Incluido:</ion-card-subtitle>
                                </ion-col>
                                <ion-col size="2"></ion-col>
                                <ion-col size="3"><ion-card-subtitle>${{ producto.price }}</ion-card-subtitle></ion-col>
                            </ion-item>
                            <ion-item class="custom-item" lines="none">
                                <ion-col size="7">
                                    <ion-card-subtitle>Producto a precio:</ion-card-subtitle>
                                </ion-col>
                                <ion-col size="2"></ion-col>
                                <ion-col size="3"><ion-card-subtitle>{{ producto.type }}</ion-card-subtitle></ion-col>
                            </ion-item>
                            <ion-item class="custom-item" lines="none">
                                <ion-col size="7">
                                    <ion-card-subtitle>Cantidad:</ion-card-subtitle>
                                </ion-col>
                                <ion-col size="2"></ion-col>
                                <ion-col size="3">
                                    <ion-buttons style="justify-content: center; margin-right: 3px;">
                                        <ion-button @click="decrease" style="font-size: 16px; font-weight: bold">-</ion-button>
                                        <ion-input style="font-size: 17px;" v-model="quantity" type="number" min="1" readonly></ion-input>
                                        <ion-button @click="increase" style="font-size: 15px; font-weight:bold">+</ion-button>
                                    </ion-buttons>
                                </ion-col>
                            </ion-item>
                            <ion-card class="total-card">
                                <ion-card-content class="total-card-content">
                                    <ion-item class="custom-item-total" lines="none">
                                        <ion-col size="7">
                                            <ion-card-title style="font-size: 23px;" color="danger">TOTAL:</ion-card-title>
                                        </ion-col>
                                        <ion-col size="1"></ion-col>
                                        <ion-col size="4">
                                            <ion-card-title style="font-size: 23px;" color="danger">${{ total.toFixed(2) }}</ion-card-title>
                                        </ion-col>
                                    </ion-item>
                                </ion-card-content>
                            </ion-card>
                            <ion-item class="custom-item" lines="none">
                                <ion-col size="12">
                                    <ion-button @click="addProduct" expand="block" class="custom-card-button">
                                        Agregar
                                        <ion-icon
                                        :icon="cartOutline"
                                        style="margin-left: 10px;"></ion-icon>
                                    </ion-button>
                                </ion-col>
                            </ion-item>
                        </ion-card-content>
                    </ion-card>
                </div>
            </ion-grid>
            <ion-toast
            :is-open="showToast"
            :message="toastMessage"
            duration="2000"
            @did-dismiss="showToast = false"
            ></ion-toast>
        </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonIcon, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonItem, IonFooter, IonTabButton, IonLabel, IonToast,
    IonGrid, IonRow, IonCol, IonImg, IonCardTitle, IonCardSubtitle, IonButton, IonBackButton, IonInput} from '@ionic/vue';
import ShopService from '@/services/ShopService';
import { Shop } from '@/interfaces/Shop';
import { ref, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import CartService from '@/services/CartService';
import { cartOutline, gift, giftOutline, homeOutline, personOutline, searchOutline, settingsOutline,} from 'ionicons/icons';

// Instancias
const route = useRoute();
const router = useRouter();
const shopService = new ShopService();
const cartService = new CartService();

// Constantes
const quantity = ref<number>(1);
const total = ref<number>(0);
const showToast = ref(false);
const toastMessage = ref('');

// Constante para e objeto del producto mostrado
const producto = ref<Shop>({id:0, quantity:0, price:0, type:'', id_product:0, id_supplier:0,
    product: {id:0, name:'', description:'', code:'',img:'', id_category:0,
        category: {id:0, name:''}
    }
});

onMounted(async () => {
    await loadProduct();
    total.value = quantity.value * producto.value.price;
});

// Metodos para incrementar o disminuir el contador de cantidad
const decrease = () => {
    if (quantity.value > 1) {
        quantity.value--;
        updateTotal();
    }
};

const increase = () => {
    quantity.value++;
    updateTotal();
};

// Metodo para actualizar el total
const updateTotal = async () => {

total.value = quantity.value * producto.value.price;
}

// Cargar el producto
const loadProduct = async () => {

    const id = route.params.id as string;
    producto.value = await shopService.findProduct(id);
}

// Agregar producto
const addProduct = async () => {

    const id_product = producto.value.product.id;
    const id_purchasing = producto.value.id;

    const response = await cartService.registerProduct(id_product, quantity.value, id_purchasing);

    if (response.message != 'success') {

        toastMessage.value = 'Error al agregar el producto';
        showToast.value = true;
        return;
    }

    router.push({ path: '/cart/my-cart' });
}


</script>

<style scoped>
/*ESTILOS DE LA PAGINA EN GENERAL*/
ion-toolbar {
  --background: #640b8d; 
  --color: white; 
}

.custom-searchbar {
    --border-radius: 20px; 
    padding-left: 0;
    padding-right: 8px;
}

.custom-background{
    background-color: #F8F8FF;
    --ion-background-color: #F8F8FF;

}

/*ESTILOS DE LAS CARD DE LOS PRODUCTOS*/ 
ion-card-subtitle{
    font-size: 16px;
}

.img-item{
    display: flex;
  flex-direction: column; /* Apila los contenedores verticalmente */
  align-items: center;
}

.custom-card{
    background-color: white;
}

.custom-card-content{
    padding: 0;
}

.custom-item{
    --padding: 0;
    --background: white;
    border: 1px;
}

.total-card-content{
    padding: 0;
}

.custom-image{
    width: 100%;
    height: 125px;
    object-fit: cover;
}

.custom-card-title{
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal; 
}

.total-card{
    box-shadow: none;            
    border: 3px solid #d3d3d3;    
    border-radius: 15px;          
    background: transparent;
    padding: 0;
}

.custom-item-total{
    --padding: 0;
    --background: white;
    border: 1px;
}

.custom-card-button{
    border-color: white;
    --background: #640b8d;
    color: white;
    padding-bottom: 10px;
    font-size: 16px;
}
</style>