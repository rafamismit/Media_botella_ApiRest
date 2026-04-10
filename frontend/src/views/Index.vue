<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-menu-button></ion-menu-button>
                </ion-buttons>
                <ion-searchbar placeholder="Buscar en 1/2 Botella" class="custom-searchbar"></ion-searchbar>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="ion-padding custom-background">
            <ion-grid>
                <ion-row>
                    <ion-card>
                        <ion-card-content class="card-content-index">
                            <img src="/fondo4.png">
                        </ion-card-content>
                    </ion-card>
                </ion-row>
                <ion-row>
                    <ion-col size="6">
                        <ion-card>
                            <ion-card-content>
                                <ion-img src="" ></ion-img>
                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                    <ion-col size="6">
                        <ion-card>
                            <ion-card-content>

                            </ion-card-content>
                        </ion-card>
                    </ion-col>
                </ion-row>
            </ion-grid>
        </ion-content>

        <ion-tabs>
            <ion-router-outlet></ion-router-outlet>
            <ion-tab-bar slot="bottom" class="custom-tab-bar">
                <ion-tab-button tab="carrito" href="">
                    <ion-icon :icon="cartOutline" />
                    <ion-label>Mi Carrito</ion-label>
                </ion-tab-button>

                <ion-tab-button tab="pedidos" href="">
                    <ion-icon :icon="beerOutline" />
                    <ion-label>Mis Pedidos</ion-label>
                </ion-tab-button>

                <ion-tab-button tab="categorias" href="">
                    <ion-icon :icon="listOutline" />
                    <ion-label>Categorias</ion-label>
                </ion-tab-button>
            </ion-tab-bar>
            </ion-tabs>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent, IonCard, IonCardContent, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonTabs, IonRouterOutlet, IonTabBar, IonTabButton, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol} from '@ionic/vue';
import { cartOutline, beerOutline, listOutline } from 'ionicons/icons';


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

/*ESTILOS DE LA IMAGEN SUPERIOR*/ 
.card-content-index {
    padding: 0; 
    margin: 0;
    line-height: 0;
}

/*ESTILOS DEL TAB-BAR*/ 
.custom-tab-bar {
  box-shadow: 0px -2px 8px rgba(0, 0, 0, 0.2); 
  border-top: 1px solid rgba(0, 0, 0, 0.1); 
  --ion-background-color: white;
}
</style>