<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/shop/categories"></ion-back-button>
                </ion-buttons>
                <ion-title>{{ name }}</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="ion-padding custom-background">
            <ion-grid>
                <ion-row>
                    <ion-col  v-for="producto in productos.filter(b => b.product.category.name === name)" size="6">
                        <ion-card :href="`/shop/products-all/${producto.id}`" class="custom-card">
                            <ion-img :src="producto.product.img" class="custom-image"></ion-img>
                            <ion-card-content class="custom-card-content">
                                <ion-card-title class="custom-card-title">{{ producto.product.name }}</ion-card-title>
                                <ion-card-subtitle style="font-size: 18px; color: red;"><strong>${{ producto.price }}</strong></ion-card-subtitle>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
            </ion-grid>
        </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonRouterOutlet, IonTabBar, IonCardHeader, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol, IonImg, IonCardTitle, IonCardSubtitle, IonTitle, IonBackButton} from '@ionic/vue';
import { cartOutline, beerOutline, listOutline } from 'ionicons/icons';
import { Shop } from '@/interfaces/Shop';
import ShopService from '@/services/ShopService';
import { onMounted, ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';

const route = useRoute();
const shopService = new ShopService();

const productos = ref<Shop[]>([]);
const name = ref<string>('');

onMounted(() => {
    index();
    getCategory();

    console.log(name.value);
})

const index = async () => {

    productos.value = await shopService.index();
}

const getCategory = async () => {

    name.value = route.params.category as string; 
}

</script>

<style scoped>
/*ESTILOS DE LA PAGINA EN GENERAL*/
ion-toolbar {
    --background: #640b8d; 
    --color: white; 
    text-align: center;
    padding-right: 50px;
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

/*ESTILOS DE LA IMAGEN SUPERIOR*/ 
.card-content-index {
    padding: 0; 
    margin: 0;
    line-height: 0;
}

/*ESTILOS DE LAS CARD DE LOS PRODUCTOS*/ 

.custom-card{
    background-color: white;
    height: 240px;
    overflow: hidden;
    cursor: pointer; 
    transition: transform 0.2s; 
    &:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.4);
    }
}

.custom-card-content{
    display: flex;
    flex-direction: column;
    text-align: center;
    --background-color: white;
}

.custom-image{
    padding-top: 5px;
    width: 100%;
    height: 140px;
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