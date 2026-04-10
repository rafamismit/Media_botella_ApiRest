<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-menu-button></ion-menu-button>
                </ion-buttons>
                <ion-title>Inicio</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-background">
            <ion-grid>
                <ion-row style="margin-top: 10px;">
                    <ion-col size="12">
                        <ion-card>
                            <ion-card-content class="card-content-index">
                                <img src="/fondo4.png">
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
                <ion-row style="margin-top: 15px;">
                    <ion-col size="12">
                        <ion-card class="rounded-card" router-link="/shop/search">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="searchOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-card-title>Buscar Bebidas</ion-card-title>
                                        <ion-card-subtitle>Buscar por nombre</ion-card-subtitle>
                                    </ion-col>
                                    <ion-col size="2">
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
                        <ion-card class="rounded-card" router-link="/shop/all-products">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="beerOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-card-title>Todas las Bebidas</ion-card-title>
                                        <ion-card-subtitle>Catálogo completo</ion-card-subtitle>
                                    </ion-col>
                                    <ion-col size="2">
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
                        <ion-card class="rounded-card" router-link="/order/user-list">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="giftOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-card-title>Mis Pedidos</ion-card-title>
                                        <ion-card-subtitle>Historial de pedidos</ion-card-subtitle>
                                    </ion-col>
                                    <ion-col size="2">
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
                        <ion-card class="rounded-card" router-link="/shop/categories">
                            <ion-card-content style="padding: 0;">
                                <ion-row>
                                    <ion-col size="3">
                                        <ion-button class="logo-col">
                                                <ion-icon slot="icon-only" :icon="listOutline"></ion-icon>
                                        </ion-button>
                                    </ion-col>
                                    <ion-col size="7">
                                        <ion-card-title>Categorias</ion-card-title>
                                        <ion-card-subtitle>Todas las categorias</ion-card-subtitle>
                                    </ion-col>
                                    <ion-col size="2">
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
            <ion-toast
            position="bottom"
            :is-open="showToast"
            :message="toastMessage"
            duration="5000"
            :icon="personCircleOutline"
            @did-dismiss="showToast = false"
            ></ion-toast>
        </ion-content>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonRouterOutlet, IonFooter, IonItem, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol, IonToast, IonCardTitle, IonCardSubtitle, IonButton, IonTitle} from '@ionic/vue';
import { arrowBackOutline, arrowForwardOutline, beerOutline, cartOutline, giftOutline, homeOutline, listOutline, personCircleOutline, searchOutline } from 'ionicons/icons';
import { watch, ref, onMounted, nextTick, computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const showToast = ref(false);
const toastMessage = ref('');

watch(() => route.path, (newPath, oldPath) => {
  if (newPath === '/home' && oldPath === '/login') {
    nextTick(() => {
        window.location.reload();
    });
  }
});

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
    margin-left: 5px; 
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

</style>