<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-item class="header-item">
                    <ion-grid>
                        <ion-row class="row-custom">
                            <ion-col size="4">
                                <ion-card class="card-custom">
                                    <ion-card-content class="card-content">
                                        <img src="/media-botella.png" class="img-custom"/>
                                    </ion-card-content>
                                </ion-card>
                            </ion-col>
                            <ion-col size="8">
                                <h5 style="margin-bottom: 2px;">Administración</h5>
                                <p style="font-size: 12px; margin-top: 0;"> &reg; 2023 &#8226; 1/2 Botella Licorería</p>
                            </ion-col>
                        </ion-row>
                    </ion-grid>
                </ion-item> 
            </ion-toolbar>
        </ion-header>
        <ion-content class="ion-padding">
            <ion-list>
                <ion-item button href="/home">
                    <ion-icon aria-hidden="true" :icon="homeOutline" />
                    <ion-label>Inicio</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/order/management-list">
                    <ion-icon aria-hidden="true" :icon="storefrontOutline"/>
                    <ion-label>Pedidos</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/purchase/index">
                    <ion-icon aria-hidden="true" :icon="bagOutline"/>
                    <ion-label>Inventario</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/product/index">
                    <ion-icon aria-hidden="true" :icon="beerOutline"/>
                    <ion-label>Productos</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/supplier/index">
                    <ion-icon aria-hidden="true" :icon="cubeOutline"/>
                    <ion-label>Proveedores</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/category/index">
                    <ion-icon aria-hidden="true" :icon="listOutline"/>
                    <ion-label>Categorías</ion-label>
                </ion-item>
                <ion-item button href="/order/sales">
                    <ion-icon aria-hidden="true" :icon="receiptOutline"/>
                    <ion-label>Ventas</ion-label>
                </ion-item>
                <ion-item button href="/user/list">
                    <ion-icon aria-hidden="true" :icon="personOutline"/>
                    <ion-label>Usuarios</ion-label>
                </ion-item>
            </ion-list>
        </ion-content>

        <ion-footer>
            <ion-toolbar class="footer">

            </ion-toolbar>
        </ion-footer>
    </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonContent,  IonList, IonItem, IonCol, IonRow, IonGrid, 
    IonToolbar, IonHeader, IonIcon, IonLabel, IonCard, IonCardContent, IonFooter
    } from '@ionic/vue';

import { homeOutline, storefrontOutline, bagOutline, beerOutline, cubeOutline, receiptOutline, wineOutline, personOutline, listOutline } from 'ionicons/icons';
</script>

<style scoped>

.card-content {
    padding: 0; 
}

ion-toolbar {
  --background: #640b8d; 
  --color: white; 
}

.custom-searchbar {
    --border-radius: 20px; 
    --padding-start: 10px; 
}

.header-item{
    --background: #640b8d; 
  --color: white; 
}

.row-custom{
    display: flex;
    align-items: center;
}

.card-custom{
    line-height: 0;
    align-items: center;
}

.img-custom{
    margin: 0 auto;
    display: block;
}

ion-icon{
    margin-right: 25px;
    margin-left: 8px;
}

.footer{
    --background: #640b8d; 
    --color: white; 
}
</style>