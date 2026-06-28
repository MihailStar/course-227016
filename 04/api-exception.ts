abstract class ApiException extends Error {
  public constructor(message?: string) {
    super(message);
    this.name = 'ApiException';
  }
}

export class ValidationException extends ApiException {
  public constructor(message?: string) {
    super(message);
    this.name = 'ValidationException';
  }
}

export class NotFoundException extends ApiException {
  public constructor(message?: string) {
    super(message);
    this.name = 'NotFoundException';
  }
}
