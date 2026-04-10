<template>
    <ion-page>
        <ion-header>
            <ion-toolbar>
                <ion-buttons slot="start">
                    <ion-back-button default-href="/home"></ion-back-button>
                </ion-buttons>
                <ion-title>Mi Cuenta</ion-title>
            </ion-toolbar>
        </ion-header>
        
        <ion-content class="custom-background">
            <ion-grid>
               <ion-row>
                    <ion-col size="12">
                        <div style="display: flex; justify-content: center; align-items: center; margin-top: 65px;">
                            <ion-img src="/user.png" style="width: 120px; height: 120px;"></ion-img>
                        </div>
                    </ion-col>
               </ion-row>
               <ion-row>
                    <ion-col size="12">
                        <br>
                        <ion-label style="margin-top: 20px; margin-left: 65px;"><strong>Nombre: </strong>{{ user.name }}</ion-label><br><br>
                        <ion-label style="margin-left: 65px;"><strong>Correo: </strong>{{ user.email }}</ion-label><br><br>
                        <ion-label style="margin-left: 65px;"><strong>Teléfono: </strong>{{ user.phone }}</ion-label><br><br>
                        <ion-label style="margin-left: 65px;"><strong>Fecha de Registro: </strong>{{ user.created_at }}</ion-label>
                    </ion-col>
               </ion-row>
               <div style="height: 1px; width: 100%; background-color: #ccc; margin: 16px 0;"></div>
               <ion-row v-if="showEdit" style="margin-top: 10px;">
                    <ion-col size="12" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div>
                            <ion-label style="font-size: 18px; margin-bottom: 10px;">EDITAR:</ion-label>
                        </div>
                        <br>
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <ion-button @click="visibility('password')" style="--background: #640b8d; --color: white;">
                                Contraseña
                            </ion-button>
                            <ion-button @click="visibility('phone')" style="--background: #640b8d; --color: white;">
                                Teléfono
                            </ion-button>
                        </div>
                    </ion-col>
                </ion-row>
                
                <!-- Actualizar Password -->
                <ion-row v-if="showPassword" style="margin-top: 30px;">
                    <ion-col size="1"></ion-col>
                    <ion-col size="10">
                        <ion-input v-model="current_password" class="custom-input" label="Contraseña actual" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Actual" type="text"></ion-input>
                        <br>
                        <ion-input v-model="new_password" class="custom-input" label="Contrseña nueva" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Nueva" type="text"></ion-input>
                        <br>
                        <ion-input v-model="confirm_password" class="custom-input" label="Confirmar contraseña" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Confirmar" type="text"></ion-input>
                        <br>
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <ion-button @click="visibility('editar')" style="--background: #640b8d; --color: white;">
                                Cancelar
                            </ion-button>
                            <ion-button @click="updatePassword" style="--background: #640b8d; --color: white;">
                                Editar
                            </ion-button>
                        </div>
                    </ion-col>
                    <ion-col size="1"></ion-col>
                </ion-row>
                <!-- Actualizar Password -->

                <!-- Actualizar Telefono -->
                 <ion-row v-if="showPhone" style="margin-top: 30px;">
                    <ion-col size="1"></ion-col>
                    <ion-col size="10">
                        <ion-input v-model="phone" class="custom-input" label="Telefono" label-placement="stacked" fill="outline"
                            shape="round" :clear-input="true" placeholder="Digite el nuevo telefono" type="text"></ion-input>
                        <br>
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <ion-button @click="visibility('editar')" style="--background: #640b8d; --color: white;">
                                Cancelar
                            </ion-button>
                            <ion-button @click="updatePhone" style="--background: #640b8d; --color: white;">
                                Editar
                            </ion-button>
                        </div>
                    </ion-col>
                    <ion-col size="1"></ion-col>
                 </ion-row>
                 <!-- Actualizar Telefono -->
            </ion-grid>

            <ion-alert 
            :is-open="showAlert"
            header="Información"
            message="Ha cambiado la contraseña, debe de iniciar sesión nuevamente"
            :buttons="alertButtons"
            @did-dismiss="showAlert = false"
            style="text-align: center;"></ion-alert>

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
import { IonPage, IonContent, IonCard, IonAlert, IonSearchbar, IonMenuButton, IonButtons, 
    IonToolbar, IonHeader, IonToast, IonBackButton, IonFooter, IonItem, IonLabel, IonIcon,
    IonGrid, IonRow, IonCol, IonImg, IonInput, IonButton, IonTitle} from '@ionic/vue';
import { arrowBackOutline, arrowForwardOutline, beerOutline, cartOutline, giftOutline, homeOutline, listOutline, personCircleOutline, searchOutline } from 'ionicons/icons';
import { watch, ref, onMounted, nextTick, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { User } from '@/interfaces/User';
import UserService from '@/services/UserService';
import AuthService from '@/services/AuthService';

// Instancias
const userService = new UserService();
const authService = new AuthService();
const router = useRouter();

// Constantes varias a utilizar
const user = ref<User>({id:0, name:'', email:'', password:'', phone:'', id_role:0, created_at:''})

const current_password = ref<string>('');
const new_password = ref<string>('');
const confirm_password = ref<string>('');
const phone =ref<string>('');

// Boleans para abrir/cerrar mensajes y bloques de codigo
const showEdit =ref(true);
const showPassword = ref(false);
const showPhone = ref(false);
const showAlert = ref(false);
const showToast = ref(false);
const toastMessage = ref('');

// Boton del alert
const alertButtons = [
    {
        text: 'OK',
        role: 'logout',
        handler: () => { logout(), showAlert.value = false }
    }
]

onMounted(() => {
    getUser();
})

// Obtener el usuario
const getUser = async () => {

    const response = await userService.getRoleUser(); 

    user.value = {
        ...response,
        created_at: formatDate(response.created_at),
    };

}

// Metodo para mostrar/ocultar los row de editar phone y password
const visibility = (section: 'editar' | 'phone' | 'password') => {
    
    if (section === 'password') {

        showEdit.value = false;
        showPhone.value = false;
        showPassword.value = true;

    } else if (section === 'phone') {

        showEdit.value = false;
        showPassword.value = false;
        showPhone.value = true;

    } else if (section === 'editar') {

        showPassword.value = false;
        showPhone.value = false;
        showEdit.value = true;

    }
}

// Metodo para actualizar la contraseña
const updatePassword = async () => {

    const response = await userService.updatePassword(current_password.value, new_password.value, confirm_password.value);

    if (response.message !== 'success') {

        toastMessage.value = 'Error al cambiar la contraseña';
        showToast.value = true;

        return
    }

    showAlert.value = true;
}

const updatePhone = async () => {

    const response = await userService.updatePhone(phone.value);

    if (response.message !== 'success') {

        toastMessage.value = 'Error al actualizar el teléfono';
        showToast.value = true;
        
        return;
    }

    toastMessage.value = 'Teléfono actualizado con exito';
    showToast.value = true;

    getUser();

    phone.value = '';
    showPhone.value = false;
    showEdit.value = true;
}

// Metodo para cerrar sesion
const logout = async () => {

const response = await authService.logout();

if (response.message === 'success') {
  
  user.value = { id: 0, name: '', email: '', password: '', phone: '', id_role: 0, created_at:''};

  nextTick(() => {
        router.push({ name: 'Login' });
    });

} else {

  toastMessage.value = 'Error al cerrar sesion';
  showToast.value = true;
}
};

// Función para formatear la fecha
function formatDate(dateString: string): string {
    const date = new Date(dateString);
    return date.toLocaleString('es-ES', {  
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    });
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

.custom-input {
    --highlight-color-focused:  #640b8d; 
    --border-color: grey; 
}
</style>