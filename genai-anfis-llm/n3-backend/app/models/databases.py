from app import db

class AnfisModelStatus(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    is_prepared = db.Column(db.Boolean, default=False)
    preparation_date = db.Column(db.DateTime)
    model_parameters = db.Column(db.Text)

    @staticmethod
    def get_current_status():
        return AnfisModelStatus.query.order_by(AnfisModelStatus.id.desc()).first()