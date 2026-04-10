export interface Cart {
    'id': number, 
    'quantity': number, 
    'id_user': number, 
    'id_product': number,

    'message'?: string,

    'product': {
        'id': number, 
        'name': string, 
        'code': string, 
        'img': string, 
        'id_category': number,
        'category': {
            'id': number,
            'name': string
        }
    }

    'purchasing': {
        'id': number,
        'id_product': number,
        'price': number
    }

}