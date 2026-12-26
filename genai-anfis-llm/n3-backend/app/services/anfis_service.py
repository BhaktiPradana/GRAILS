import os

from app.models.databases import AnfisModelStatus

class AnfisService:
    def __init__(self, model):
        self.model = model

    def prepare_model(self, source_type, source):
        """Prepare the model from either API or Excel"""
        try:
            if source_type == 'api':
                success = self.model.prepare_from_api(source)
            elif source_type == 'excel':
                file_path = os.path.join(os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..')),
                                         'app', 'files', 'bb screw 1.xlsx')
                success = self.model.prepare_from_excel(file_path)
            else:
                return {
                    'status': 'error',
                    'message': 'Invalid source type'
                }

            return {
                'status': 'success' if success else 'error',
                'message': 'Model prepared successfully' if success else 'Failed to prepare model'
            }
        except Exception as e:
            return {
                'status': 'error',
                'message': str(e)
            }

    def predict_values(self, z_values):
        try:
            if not self.model.is_prepared:
                return {
                    'status': 'error',
                    'message': 'Model is not prepared. Please prepare the model first.'
                }

            predictions = self.model.predict(z_values)
            return {
                'status': 'success',
                'data': predictions
            }
        except Exception as e:
            return {
                'status': 'error',
                'message': str(e)
            }

    def predict_inverse_values(self, torque_values, depth_values):
        try:
            if not self.model.is_prepared:
                return {
                    'status': 'error',
                    'message': 'Model is not prepared. Please prepare the model first.'
                }

            predictions = self.model.predict_inverse(torque_values, depth_values)
            print('prediction', predictions)

            return {
                'status': 'success',
                'data': predictions
            }
        except Exception as e:
            return {
                'status': 'error',
                'message': str(e)
            }

    def get_model_status(self):
        """Get current model status"""
        status = AnfisModelStatus.get_current_status()
        if status:
            return {
                'status': 'success',
                'data': {
                    'is_prepared': status.is_prepared,
                    'preparation_date': status.preparation_date.isoformat() if status.preparation_date else None
                }
            }
        return {
            'status': 'success',
            'data': {
                'is_prepared': False,
                'preparation_date': None
            }
        }
