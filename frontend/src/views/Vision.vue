<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/acerca-de"></ion-back-button>
                </ion-buttons>
                <ion-title>Misión y Visión</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-background">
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
                        <ion-card style="margin-bottom: 2px; margin-top: 50px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 17px; color: black;">Misión</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-label>
                                    Proveer a nuestros clientes una amplia selección de bebidas alcohólicas 
                                    de alta calidad, promoviendo experiencias únicas y momentos memorables.
                                     Nos comprometemos a garantizar un servicio excepcional, precios competitivos 
                                     y un enfoque en el consumo responsable.
                                </ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="margin-bottom: 2px; margin-top: 40px;">
                            <ion-card-content style="text-align: center;">
                                <ion-label style="font-size: 17px; color: black;">Visión</ion-label>
                            </ion-card-content>
                        </ion-card>
                        <ion-card style="--background: white; margin-top: 0; padding-top: 0;">
                            <ion-card-content>
                                <ion-label>
                                    Convertirnos en la tienda líder en el mercado de bebidas alcohólicas, reconocida
                                     por nuestra excelencia en calidad, variedad y servicio. Aspiramos a ser un 
                                     referente en el sector, fomentando la sostenibilidad y contribuyendo al disfrute 
                                     responsable en cada ocasión especial.
                                </ion-label>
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