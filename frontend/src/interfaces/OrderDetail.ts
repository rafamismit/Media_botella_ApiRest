export interface OrderDetail {
    'id': number, 
    'quantity': number, 
    'unit_price': number, 
    'id_product': number, 
    'id_order': number,  
    'id_purchasing': number

    'message'?: string,

    'product': {
            'id': number, 
            'name': string, 
            'code': string,
            'img': string, 
            'id_category': number,
    }
}