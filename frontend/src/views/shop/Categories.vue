<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/home"></ion-back-button>
                </ion-buttons>
                <ion-title>Categorias</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-background">
            <ion-grid>
                <ion-row style="margin-top: 150px;">
                    <ion-col size="12">
                        <ion-card class="rounded-card" @click="cerveza">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="6" style="display: flex; align-items: center; justify-content: center;">
                                        <ion-label style="font-size: 25px;">Cerveza</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-button class="arrow-col">
                                                <ion-icon slot="icon-only" :icon="arrowForwardOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                </ion-row>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
                <ion-row>
                    <ion-col size="12">
                        <ion-card class="rounded-card" @click="ron">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="6" style="display: flex; align-items: center; justify-content: center;">
                                        <ion-label style="font-size: 25px;">Ron</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-button class="arrow-col">
                                                <ion-icon slot="icon-only" :icon="arrowForwardOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                </ion-row>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
                <ion-row>
                    <ion-col size="12">
                        <ion-card class="rounded-card" @click="vino">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="6" style="display: flex; align-items: center; justify-content: center;">
                                        <ion-label style="font-size: 25px;">Vino</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-button class="arrow-col">
                                                <ion-icon slot="icon-only" :icon="arrowForwardOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                </ion-row>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
                <ion-row>
                    <ion-col size="12">
                        <ion-card class="rounded-card" @click="vodka">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="6" style="display: flex; align-items: center; justify-content: center;">
                                        <ion-label style="font-size: 25px;">Vodka</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-button class="arrow-col">
                                                <ion-icon slot="icon-only" :icon="arrowForwardOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                </ion-row>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
                <ion-row>
                    <ion-col size="12">
                        <ion-card class="rounded-card" @click="whisky">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="6" style="display: flex; align-items: center; justify-content: center;">
                                        <ion-label style="font-size: 25px;">Whisky</ion-label>
                                    </ion-col>
                                    <ion-col size="3">
                                        <ion-button class="arrow-col">
                                                <ion-icon slot="icon-only" :icon="arrowForwardOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                </ion-row>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
            </ion-grid>
            
        </ion-content>

        <ion-footer>
            <ion-toolbar class="footer">

            </ion-toolbar>
        </ion-footer>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonBackButton, IonFooter, IonItem, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol, IonToast, IonCardSubtitle, IonButton, IonTitle} from '@ionic/vue';
import { arrowBackOutline, arrowForwardOutline, beerOutline, cartOutline, giftOutline, homeOutline, listOutline, personCircleOutline, searchOutline } from 'ionicons/icons';
import { watch, ref, onMounted, nextTick, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();

const category = ref<string>('');

const cerveza = async () => {

    category.value = 'Cerveza';

    router.push({path: `/shop/categories/${category.value}`});
}

const ron = async () => {

    category.value = 'Ron';

    router.push({path: `/shop/categories/${category.value}`});
}

const vino = async () => {

    category.value = 'Vino';

    router.push({path: `/shop/categories/${category.value}`});
}

const vodka = async () => {

    category.value = 'Vodka';

    router.push({path: `/shop/categories/${category.value}`});
}

const whisky = async () => {

    category.value = 'Whisky';

    router.push({path: `/shop/categories/${category.value}`});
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

.custom-background{
    background-color: white;
    --ion-background-color: white;

}

/*ESTILOS DE LA IMAGEN SUPERIOR*/ 
.card-content-index {
    padding: 0; 
    margin: 0;
    line-height: 0;
    width: 250px;
    height: 200px;
}

/*ESTILOS DE LOS CARD-BOTONES*/ 
.rounded-card{
    border-radius: 50px; 
    padding: 0;
    cursor: pointer; 
    transition: transform 0.2s; 
    &:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.4);
    }
}

.logo-col{
    --background: #640b8d; 
    --color: white;
    margin-left: 10px;
    --background-activated: transparent;
    --box-shadow: none;
    --border-radius: 100%; 
    border: none; 
    padding: 0; 
    --ripple-color: transparent; 
}

.arrow-col{
    --color: #640b8d;
    margin-left: 40px; 
    --background: transparent; 
    --background-activated: white; 
    --box-shadow: none; 
    --border-radius: 0; 
    border: none; 
    padding: 0; 
    --background-activated: transparent; 
    --background-focused: transparent; 
    --background-hover: transparent; 
    --ripple-color: transparent; 
}

.image-container {
    display: flex;
    justify-content: center;
    align-items: center;
}

.footer{
    --background: #640b8d; 
    --color: white; 
}
</style>