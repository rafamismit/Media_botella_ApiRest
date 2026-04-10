<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-item lines="none" class="item-toolbar" style="border: none;">
                    <ion-buttons slot="start">
                        <ion-back-button default-href="/home"></ion-back-button>
                    </ion-buttons>

                    <ion-buttons slot="end">
                        <ion-menu-button></ion-menu-button>
                    </ion-buttons>
                </ion-item>
                <ion-item lines="none" class="item-toolbar" style="border: none;">
                    <ion-searchbar v-model="busqueda" @ionInput="filterProducts" placeholder="Buscar por nombre" class="custom-searchbar" ></ion-searchbar>
                </ion-item>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class=" custom-background">
            <ion-grid>
                <div v-for="producto in filteredProducts">
                    <ion-card class="custom-card" :href="`/shop/products-search/${producto.id}`">
                        <ion-card-content>
                            <ion-row>
                                <ion-col size="4">
                                    <ion-img style="width: 110px; height: 90px;" :src="producto.product.img" ></ion-img>
                                </ion-col>

                                <ion-col size="8">
                                    <ion-label style="font-size: 19px;" color="dark"><strong>{{ producto.product.name }}</strong></ion-label><br>
                                    <ion-label style="font-size: 17px;"><strong>{{ producto.product.category.name }}</strong></ion-label><br>
                                    <ion-label style="font-size: 19px;" color="danger">${{ producto.price }}</ion-label>
                                </ion-col>
                            </ion-row>
                        </ion-card-content>
                    </ion-card>
                </div>
            </ion-grid>
        </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonRouterOutlet, IonTabBar, IonTabButton, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol, IonImg, IonFooter, IonCardSubtitle, IonButton, IonBackButton, IonItem} from '@ionic/vue';
import { Shop } from '@/interfaces/Shop';
import ShopService from '@/services/ShopService';
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const shopService = new ShopService();

const productos = ref<Shop[]>([]);
const busqueda = ref('');
const filteredProducts = ref<Shop[]>([]);

onMounted(() => {
    index();
})

const index = async () => {

    productos.value = await shopService.index();
}

const filterProducts = () => {
    const query = busqueda.value.toLowerCase();
    if (query) {

        filteredProducts.value = productos.value.filter(producto => 
        producto.product.name.toLowerCase().includes(query));
        
    } else {

        filteredProducts.value = []; 
    }
};

</script>

<style scoped>
/*ESTILOS DE LA PAGINA EN GENERAL*/
ion-toolbar {
    --background: #640b8d; 
    --color: white; 
}

.item-toolbar{
    --background: #640b8d; 
    --color: white; 
}

.custom-searchbar {
    --border-radius: 20px; 
    padding: 0;
    --height: 10px;
    padding-bottom: 10px;
    padding-top: 5px;
}

.custom-searchbar .searchbar-input-container {
  height: 10px; /* Ajusta la altura deseada */
}

.custom-background{
    background-color: #F8F8FF;
    --ion-background-color: #F8F8FF;

}

/*ESTILOS DE LA IMAGEN SUPERIOR*/ 
.card-content-index {
    padding: 0; 
    margin: 0;
    line-height: 0;
}

/*ESTILOS DE LAS CARD DE LOS PRODUCTOS*/ 
ion-card-subtitle{
    font-size: 15px;
}

.custom-card{
    background-color: white;
    overflow: hidden;
    cursor: pointer; 
    transition: transform 0.2s; 
    &:hover {
        transform: scale(1.00);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.4);
    }
}

.custom-card-content{
    display: flex;
    flex-direction: column;
}

.custom-image{
    width: 100%;
    height: 125px;
    object-fit: cover;
}

.custom-card-title{
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal; 
}

.custom-card-button{
    --ion-color-primary: #640b8d; 
    color: var(--ion-color-primary);
    border-color: var(--ion-color-primary);
}

</style>